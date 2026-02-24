<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MemberCardController extends Controller
{
    public function download($id)
    {
        $member = Member::findOrFail($id);

        // Card dimensions
        $width = 1000; // px
        $height = 600; // px

        // Redesign card: rounded card with subtle shadow, photo frame, clearer typography
        $name = $member->name ?? '';
        $code = $member->member_code ?? ('M' . str_pad($member->id, 6, '0', STR_PAD_LEFT));
        $package = optional($member->memberPackage)->name ?? '';
        $expired = optional($member->expired_date)?->format('Y-m-d') ?? '';

        // create canvas with transparent background
        $img = imagecreatetruecolor($width, $height);
        imagesavealpha($img, true);
        $trans = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $trans);

        // Colors
        $cardBg = imagecolorallocate($img, 255, 255, 255);
        $shadow = imagecolorallocatealpha($img, 0, 0, 0, 60);
        $accent = imagecolorallocate($img, 14, 165, 233); // cyan
        $header = imagecolorallocate($img, 17, 24, 39); // dark
        $textDark = imagecolorallocate($img, 17, 24, 39);
        $muted = imagecolorallocate($img, 82, 88, 101);
        $danger = imagecolorallocate($img, 239, 68, 68);

        // card dimensions and position
        $pad = 40;
        $cardW = $width - ($pad * 2);
        $cardH = $height - ($pad * 2);
        $cardX = $pad;
        $cardY = $pad;
        $radius = 20;

        // helper: rounded rectangle
        $drawRoundedRect = function ($image, $x, $y, $w, $h, $r, $color) {
            // filled center
            imagefilledrectangle($image, $x + $r, $y, $x + $w - $r, $y + $h, $color);
            imagefilledrectangle($image, $x, $y + $r, $x + $w, $y + $h - $r, $color);
            // corners
            imagefilledellipse($image, $x + $r, $y + $r, $r * 2, $r * 2, $color);
            imagefilledellipse($image, $x + $w - $r, $y + $r, $r * 2, $r * 2, $color);
            imagefilledellipse($image, $x + $r, $y + $h - $r, $r * 2, $r * 2, $color);
            imagefilledellipse($image, $x + $w - $r, $y + $h - $r, $r * 2, $r * 2, $color);
        };

        // shadow (offset)
        $drawRoundedRect($img, $cardX + 8, $cardY + 8, $cardW, $cardH, $radius, $shadow);
        // card background
        $drawRoundedRect($img, $cardX, $cardY, $cardW, $cardH, $radius, $cardBg);

        // header stripe
        $headerH = 120;
        $drawRoundedRect($img, $cardX, $cardY, $cardW, $headerH, $radius, $header);
        // accent bar under header
        imagefilledrectangle($img, $cardX, $cardY + $headerH - 6, $cardX + 160, $cardY + $headerH, $accent);

        // Photo frame
        $photoX = $cardX + 40;
        $photoY = $cardY + $headerH + 20;
        $photoW = 220;
        $photoH = 220;

        // photo background (light gray)
        $photoBg = imagecolorallocate($img, 246, 247, 248);
        $drawRoundedRect($img, $photoX - 6, $photoY - 6, $photoW + 12, $photoH + 12, 16, $photoBg);

        // place member photo if exists
        if ($member->photo_path && Storage::exists($member->photo_path)) {
            try {
                $photoPath = Storage::path($member->photo_path);
                $info = getimagesize($photoPath);
                if ($info) {
                    $mime = $info['mime'];
                    switch ($mime) {
                        case 'image/png':
                            $src = imagecreatefrompng($photoPath);
                            break;
                        case 'image/gif':
                            $src = imagecreatefromgif($photoPath);
                            break;
                        default:
                            $src = imagecreatefromjpeg($photoPath);
                            break;
                    }
                    if ($src) {
                        $resized = imagecreatetruecolor($photoW, $photoH);
                        // preserve alpha for png
                        imagealphablending($resized, false);
                        imagesavealpha($resized, true);
                        imagecopyresampled($resized, $src, 0, 0, 0, 0, $photoW, $photoH, imagesx($src), imagesy($src));
                        imagecopy($img, $resized, $photoX, $photoY, 0, 0, $photoW, $photoH);
                        imagedestroy($resized);
                        imagedestroy($src);
                    }
                }
            } catch (\Exception $e) {
                // ignore
            }
        } else {
            // placeholder initials box
            $initialsBg = imagecolorallocate($img, 238, 242, 255);
            $drawRoundedRect($img, $photoX, $photoY, $photoW, $photoH, 12, $initialsBg);
            $initials = strtoupper(substr(trim($name), 0, 1));
            imagestring($img, 5, $photoX + ($photoW / 2) - 8, $photoY + ($photoH / 2) - 8, $initials, $header);
        }

        // typography
        $fontPath = resource_path('fonts/arial.ttf');
        $useTtf = file_exists($fontPath);

        $textX = $photoX + $photoW + 40;
        $textY = $photoY + 40;

        if ($useTtf) {
            imagettftext($img, 28, 0, $textX, $textY, $textDark, $fontPath, $name);
            imagettftext($img, 18, 0, $textX, $textY + 50, $muted, $fontPath, 'Kode: ' . $code);
            imagettftext($img, 16, 0, $textX, $textY + 90, $muted, $fontPath, 'Paket: ' . $package);
            imagettftext($img, 16, 0, $textX, $textY + 130, $danger, $fontPath, 'Berakhir: ' . $expired);
        } else {
            imagestring($img, 5, $textX, $textY - 20, $name, $textDark);
            imagestring($img, 3, $textX, $textY + 30, 'Kode: ' . $code, $muted);
            imagestring($img, 3, $textX, $textY + 70, 'Paket: ' . $package, $muted);
            imagestring($img, 3, $textX, $textY + 110, 'Berakhir: ' . $expired, $danger);
        }

        // footer small text
        imagestring($img, 2, $cardX + 20, $cardY + $cardH - 30, 'Generated by Web Gym', $muted);

        // add QR code to final image (generate PNG binary via the QR facade)
        try {
            $qrData = route('members.card.preview', $member->id);
            $qrPng = QrCode::format('png')->size(160)->generate($qrData);
            if ($qrPng) {
                $qrImg = imagecreatefromstring($qrPng);
                $qrW = imagesx($qrImg);
                $qrH = imagesy($qrImg);
                // place at bottom-right inside card padding
                $destX = $cardX + $cardW - $qrW - 40;
                $destY = $cardY + $cardH - $qrH - 40;
                imagecopyresampled($final, $qrImg, $destX, $destY, 0, 0, $qrW, $qrH, $qrW, $qrH);
                imagedestroy($qrImg);
            }
        } catch (\Throwable $e) {
            // ignore QR errors
        }

        // capture as JPEG
        ob_start();
        // convert to true color with white background for JPEG
        $final = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($final, 255, 255, 255);
        imagefill($final, 0, 0, $bg);
        imagecopy($final, $img, 0, 0, 0, 0, $width, $height);
        imagejpeg($final, null, 90);
        $jpeg = ob_get_clean();
        imagedestroy($img);
        imagedestroy($final);

        $filename = 'member_card_' . $member->id . '.jpg';

        return response($jpeg, 200)
            ->header('Content-Type', 'image/jpeg')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function preview($id)
    {
        $member = Member::with('memberPackage')->findOrFail($id);

        return view('members.card', compact('member'));
    }
}
