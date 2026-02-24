Table users {
  id bigint [pk, increment]
  name varchar
  email varchar
  password varchar
  role varchar  // admin, kasir, instruktur
  created_at timestamp
  updated_at timestamp
}

Table member_packages {
  id bigint [pk, increment]
  name varchar              // Bulanan, 3 Bulan, 6 Bulan
  duration_day int          // 30, 90, 180
  price decimal
  created_at timestamp
  updated_at timestamp
}

Table members {
  id bigint [pk, increment]
  member_code varchar [unique]
  name varchar
  phone varchar
  start_date date [null]
  expired_date date [null]
  status varchar            // active, expired, inactive
  created_at timestamp
  updated_at timestamp
}

Table products {
  id bigint [pk, increment]
  name varchar
  price decimal
  stock int
  created_at timestamp
  updated_at timestamp
}

Table transactions {
  id bigint [pk, increment]
  invoice varchar [unique]
  type varchar              // registration, renewal, daily_pass, product
  member_id bigint [null]
  amount decimal
  payment_method varchar    // cash, transfer, qris
  user_id bigint
  created_at timestamp
  updated_at timestamp
}

Table transaction_items {
  id bigint [pk, increment]
  transaction_id bigint
  product_id bigint [null]
  package_id bigint [null]
  quantity int
  price decimal
  subtotal decimal
}

Table attendances {
  id bigint [pk, increment]
  member_id bigint
  check_in_at timestamp
  check_out_at timestamp [null]
}

Table gym_classes {
  id bigint [pk, increment]
  name varchar
  description text
  created_at timestamp
  updated_at timestamp
}

Table class_schedules {
  id bigint [pk, increment]
  class_id bigint
  instructor_id bigint
  day varchar               // Monday, Tuesday, etc.
  start_time time
  end_time time
  capacity int
  created_at timestamp
  updated_at timestamp
}

Table class_bookings {
  id bigint [pk, increment]
  schedule_id bigint
  member_id bigint
  status varchar            // pending, confirmed, attended, cancelled
  created_at timestamp
  updated_at timestamp
}

Ref: transactions.member_id > members.id
Ref: transactions.user_id > users.id
Ref: transaction_items.transaction_id > transactions.id
Ref: transaction_items.product_id > products.id
Ref: transaction_items.package_id > member_packages.id
Ref: attendances.member_id > members.id
Ref: class_schedules.class_id > gym_classes.id
Ref: class_schedules.instructor_id > users.id
Ref: class_bookings.schedule_id > class_schedules.id
Ref: class_bookings.member_id > members.id

