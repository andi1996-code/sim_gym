<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\MemberPackage;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GymApiController extends Controller
{
    /**
     * Scan member by code.
     */
    public function scanMember($code)
    {
        $member = Member::with('memberPackage')->where('member_code', $code)->first();

        if (!$member) {
            return response()->json(['message' => 'Member tidak ditemukan'], 404);
        }

        return response()->json([
            'member' => $member,
            'is_active' => $member->isActive(),
        ]);
    }

    /**
     * List all products.
     */
    public function getProducts()
    {
        return response()->json(Product::where('stock', '>', 0)->get());
    }

    /**
     * List all member packages.
     */
    public function getPackages()
    {
        return response()->json(MemberPackage::all());
    }

    /**
     * Process a new transaction.
     */
    public function processTransaction(Request $request)
    {
        $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'cart' => 'required|array|min:1',
            'payment_method' => 'required|string',
            'total' => 'required|numeric',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $transaction = Transaction::create([
                    'invoice' => 'INV-' . time(),
                    'type' => $this->getTransactionType($request->cart),
                    'member_id' => $request->member_id,
                    'amount' => $request->total,
                    'payment_method' => $request->payment_method,
                    'user_id' => auth()->id() ?? 1, // Fallback for dev if auth not yet fully implemented in client
                ]);

                foreach ($request->cart as $item) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item['type'] === 'product' ? $item['id'] : null,
                        'package_id' => $item['type'] === 'package' ? $item['id'] : null,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['price'] * $item['quantity'],
                    ]);

                    if ($item['type'] === 'product') {
                        Product::find($item['id'])->decrement('stock', $item['quantity']);
                    }

                    if ($item['type'] === 'package' && $request->member_id) {
                        $member = Member::find($request->member_id);
                        $package = MemberPackage::find($item['id']);
                        $member->update([
                            'status' => 'active',
                            'expired_date' => now()->addDays($package->duration_day),
                        ]);
                    }
                }

                return response()->json([
                    'message' => 'Transaksi berhasil diproses',
                    'transaction' => $transaction->load('transactionItems'),
                ]);
            });
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Process attendance scan (check-in/out).
     */
    public function processAttendance(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        
        $member = Member::where('member_code', $request->code)->first();

        if (!$member) {
            return response()->json(['message' => 'Member tidak ditemukan'], 404);
        }

        if (!$member->isActive()) {
            return response()->json(['message' => 'Membership sudah kadaluarsa/tidak aktif'], 403);
        }

        $activeAttendance = Attendance::where('member_id', $member->id)
            ->whereNull('check_out_at')
            ->orderBy('check_in_at', 'desc')
            ->first();

        if ($activeAttendance) {
            $activeAttendance->update(['check_out_at' => now()]);
            return response()->json([
                'action' => 'CHECK-OUT',
                'member_name' => $member->name,
                'time' => now()->toTimeString(),
            ]);
        } else {
            Attendance::create([
                'member_id' => $member->id,
                'check_in_at' => now(),
            ]);
            return response()->json([
                'action' => 'CHECK-IN',
                'member_name' => $member->name,
                'time' => now()->toTimeString(),
            ]);
        }
    }

    private function getTransactionType($cart)
    {
        foreach ($cart as $item) {
            if ($item['type'] === 'package') return 'renewal';
        }
        return 'product';
    }
}
