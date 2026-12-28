# UML MM Entertainment Booking

Dokumen ini memodelkan alur utama sistem reservasi MM Entertainment menggunakan Mermaid.

## 1. Use Case Diagram

```mermaid
flowchart LR
    Customer([Customer])
    Admin([Admin])
    Management([Management])
    SuperAdmin([Super Admin])
    Midtrans([Midtrans])

    subgraph CustomerUseCases [Use Case Customer]
        UC1([Melihat katalog dan detail ruangan])
        UC2([Daftar dan login])
        UC3([Mengisi serta mengonfirmasi booking])
        UC4([Melakukan pembayaran])
        UC5([Melihat status pembayaran dan invoice])
        UC6([Mengelola profil dan web push])
        UC7([Mengirim review])
    end

    subgraph AdminUseCases [Use Case Admin]
        UC8([Mengelola booking dan jadwal])
        UC9([Mengelola ruangan, paket, dan pelanggan])
        UC10([Mengelola review dan konten galeri])
        UC11([Melihat laporan dan notifikasi])
    end

    subgraph ManagementUseCases [Use Case Management]
        UC12([Melihat dashboard dan booking])
        UC13([Melihat laporan])
    end

    subgraph SuperAdminUseCases [Use Case Super Admin]
        UC14([Mengelola semua data sistem])
        UC15([Mengelola pengaturan])
    end

    subgraph ExternalUseCases [Use Case Eksternal]
        UC16([Memproses charge pembayaran])
        UC17([Mengirim webhook pembayaran])
        UC18([Memperbarui status dan mengonfirmasi booking])
    end

    Customer --> UC1
    Customer --> UC2
    Customer --> UC3
    Customer --> UC4
    Customer --> UC5
    Customer --> UC6
    Customer --> UC7

    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Admin --> UC11

    Management --> UC12
    Management --> UC13

    SuperAdmin --> UC14
    SuperAdmin --> UC15

    Midtrans --> UC16
    Midtrans --> UC17
    UC17 --> UC18
    UC4 --> UC16
    UC16 --> UC17
    UC18 --> UC5
```

## 2. Activity Diagram - Proses Booking dan Pembayaran

```mermaid
flowchart TD
    A([Mulai]) --> B[Customer membuka katalog ruangan]
    B --> C[Pilih ruangan]
    C --> D[Lihat detail ruangan]
    D --> E[Isi data booking]
    E --> F[Pilih skema ruangan]
    F --> G{Kategori ruangan}

    G -->|Guest House| H[Tentukan tanggal check-in dan check-out]
    G -->|Meeting Room| I[Tentukan tanggal dan durasi jam/blok]
    G -->|Function Hall| J[Pilih sesi atau full day]

    H --> K[Pilih paket dan tambahan]
    I --> K
    J --> K
    K --> L[Hitung harga dan biaya tambahan]
    L --> M{Customer sudah login}

    M -->|Belum| N[Login atau daftar akun]
    N --> O{Autentikasi berhasil}
    O -->|Tidak| N
    O -->|Ya| P

    M -->|Ya| P[Buka halaman konfirmasi]
    P --> Q[Setujui syarat dan ketentuan]
    Q --> R{Disetujui}
    R -->|Tidak| P
    R -->|Ya| S[Validasi ketersediaan slot]

    S --> T{Slot tersedia}
    T -->|Tidak| U[Tampilkan slot tidak tersedia]
    U --> E
    T -->|Ya| V[Buat booking status Menunggu Pembayaran]
    V --> W[Tahan slot sesuai durasi hold]
    W --> X[Buat data pembayaran dan order Midtrans]
    X --> Y[Pilih metode pembayaran]
    Y --> Z[Kirim charge ke Midtrans]
    Z --> AA{Status pembayaran}

    AA -->|Berhasil| AB[Midtrans mengirim webhook settlement/capture]
    AB --> AC[Validasi signature webhook]
    AC --> AD{Signature valid}
    AD -->|Tidak| AE[Tolak webhook]
    AD -->|Ya| AF[Set payment menjadi Lunas]
    AF --> AG[Set booking menjadi Dikonfirmasi]
    AG --> AH[Buat invoice]
    AH --> AI[Kirim notifikasi dan tampilkan pembayaran sukses]

    AA -->|Belum dibayar| AJ[Tampilkan instruksi pembayaran]
    AJ --> Z
    AA -->|Gagal atau dibatalkan| AK[Update status gagal/dibatalkan]
    AA -->|Waktu habis| AL[Set booking Kedaluwarsa]

    AE --> AM([Selesai])
    AI --> AM
    AK --> AM
    AL --> AM
```

## 3. Sequence Diagram - Pembayaran dan Webhook

```mermaid
sequenceDiagram
    actor Customer
    participant BookingPage as Booking & Confirmation
    participant BookingService
    participant AvailabilityService
    participant Database
    participant PaymentService
    participant Midtrans
    participant Webhook as Midtrans Webhook Controller
    participant InvoiceService
    participant Notification as Notification & Push

    Customer->>BookingPage: Isi data dan konfirmasi booking
    BookingPage->>BookingService: createBooking(payload)
    BookingService->>Database: Lock room record
    BookingService->>AvailabilityService: isAvailable(roomId, start, end)
    AvailabilityService->>Database: Periksa booking dan jadwal terblokir
    Database-->>AvailabilityService: Hasil ketersediaan

    alt Slot tersedia
        AvailabilityService-->>BookingService: Available
        BookingService->>Database: Buat Booking Pending Payment
        BookingService->>Database: Buat Booking Details
        BookingService->>Database: Buat Payment Unpaid
        BookingService-->>BookingPage: Booking result
        BookingPage-->>Customer: Redirect ke halaman payment
    else Slot tidak tersedia
        AvailabilityService-->>BookingService: Not available
        BookingService-->>BookingPage: Throw slot unavailable
        BookingPage-->>Customer: Tampilkan pesan gagal
    end

    Customer->>PaymentService: Pilih metode pembayaran
    PaymentService->>Midtrans: Core API charge
    Midtrans-->>PaymentService: Transaction details dan status
    PaymentService->>Database: Simpan snap_token/status/detail pembayaran
    PaymentService-->>Customer: Tampilkan instruksi pembayaran

    Midtrans->>Webhook: POST /midtrans/webhook
    Webhook->>PaymentService: handleWebhook(payload)
    PaymentService->>PaymentService: Hitung dan cocokkan signature SHA-512

    alt Payload dan signature valid
        PaymentService->>Database: Update Payment
        alt settlement/capture
            PaymentService-->>Webhook: Status Lunas
            Webhook->>BookingService: confirmPayment(orderId, payload)
            BookingService->>Database: Update Payment Lunas
            BookingService->>Database: Update Booking Dikonfirmasi
            BookingService->>Notification: Kirim ticket dan push confirmation
            BookingService->>InvoiceService: ensureForBooking(booking)
            InvoiceService->>Database: Simpan/baca invoice
            InvoiceService-->>BookingService: Invoice tersedia
            BookingService-->>Webhook: Booking dikonfirmasi
            Webhook-->>Midtrans: 200 Webhook processed
            Midtrans-->>Customer: Redirect/kembali ke halaman payment
        else deny/cancel/expire
            PaymentService->>Database: Update status pembayaran
            PaymentService-->>Webhook: Status gagal/dibatalkan/kedaluwarsa
            Webhook-->>Midtrans: 200 Webhook processed
        end
    else Payload atau signature tidak valid
        PaymentService-->>Webhook: Invalid payload/signature
        Webhook-->>Midtrans: 400 Webhook error
    end
```

## 4. Flowchart - Navigasi dan Peran Pengguna

```mermaid
flowchart TD
    START([Kunjungi Aplikasi]) --> HOME[Halaman Utama]
    HOME --> CAT[Pilih Katalog Ruangan]
    CAT --> DETAIL[Halaman Detail Ruangan]
    DETAIL --> LOGIN_CHECK{Sudah login}

    LOGIN_CHECK -->|Tidak| LOGIN[Halaman Login/Register]
    LOGIN_CHECK -->|Ya| FORM[Isi Form Booking]

    LOGIN --> AUTH{Berhasil autentikasi}
    AUTH -->|Tidak| LOGIN
    AUTH -->|Ya| ROLE{Peran pengguna}

    ROLE -->|Customer| FORM
    ROLE -->|Admin| ADMIN_DASH[Dashboard Admin]
    ROLE -->|Management| ADMIN_DASH
    ROLE -->|Super Admin| ADMIN_DASH

    FORM --> CONFIRM[Konfirmasi Data]
    CONFIRM --> PAYMENT[Halaman Pembayaran]
    PAYMENT --> PAID{Pembayaran berhasil}
    PAID -->|Ya| SUCCESS[Halaman Pembayaran Berhasil]
    PAID -->|Belum| CHECK[Periksa Status Pembayaran]
    CHECK --> PAYMENT
    PAID -->|Gagal/Batal| FAILED[Halaman Pembayaran Gagal]

    SUCCESS --> INVOICE[Unduh atau lihat invoice]
    SUCCESS --> REVIEW[Tulis review]
    FAILED --> PAYMENT

    ADMIN_DASH --> MANAGE{Pilih menu admin}
    MANAGE -->|Booking| BOOK_MGR[Kelola Booking]
    MANAGE -->|Ruangan| ROOM_MGR[Kelola Ruangan]
    MANAGE -->|Paket| PACKAGE_MGR[Kelola Paket]
    MANAGE -->|Jadwal| SCHEDULE_MGR[Kelola Jadwal]
    MANAGE -->|Pelanggan| CUSTOMER_MGR[Kelola Pelanggan]
    MANAGE -->|Laporan| REPORT[Lihat laporan dan cetak]
    MANAGE -->|Review| REVIEW_MGR[Kelola Review]
    MANAGE -->|Konten| CONTENT_MGR[Kelola Konten dan Galeri]
    MANAGE -->|Notifikasi| NOTIF[Lihat Notifikasi]

    BOOK_MGR --> ADMIN_DASH
    ROOM_MGR --> ADMIN_DASH
    PACKAGE_MGR --> ADMIN_DASH
    SCHEDULE_MGR --> ADMIN_DASH
    CUSTOMER_MGR --> ADMIN_DASH
    REPORT --> ADMIN_DASH
    REVIEW_MGR --> ADMIN_DASH
    CONTENT_MGR --> ADMIN_DASH
    NOTIF --> ADMIN_DASH
```

## 5. Class Diagram

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string phone
        +string password
        +UserRole role
        +bool is_active
        +canAccessAdmin() bool
    }

    class Customer {
        +int id
        +int user_id
        +string name
        +string email
        +string phone
        +string identity_no
        +string city
    }

    class RoomCategory {
        +int id
        +string name
        +string slug
        +BookingScheme scheme
        +bool is_active
    }

    class Room {
        +int id
        +int room_category_id
        +string name
        +string code
        +int capacity_min
        +int capacity_max
        +int base_price
        +decimal size_sqm
        +string description
        +bool is_active
        +thumbnailUrl() string
        +galleryImageUrls() array
    }

    class Facility {
        +int id
        +string name
        +bool is_active
    }

    class Package {
        +int id
        +int room_category_id
        +string name
        +string type
        +string unit
        +int price
        +bool is_active
    }

    class Gallery {
        +int id
        +int room_id
        +string image_url
        +string caption
        +int order_no
        +imageUrl() string
    }

    class ScheduleBlock {
        +int id
        +int room_id
        +datetime start_at
        +datetime end_at
        +string reason
    }

    class Booking {
        +int id
        +string booking_code
        +int customer_id
        +int room_id
        +BookingStatus status
        +int total_amount
        +datetime expires_at
        +datetime check_in_at
        +datetime check_out_at
        +array booking_details
        +isPendingPayment() bool
        +isConfirmed() bool
        +isExpired() bool
    }

    class BookingDetail {
        +int id
        +int booking_id
        +int package_id
        +string item_type
        +int unit_price
        +int quantity
        +int subtotal
    }

    class Payment {
        +int id
        +int booking_id
        +string order_id
        +int amount
        +string payment_type
        +PaymentStatus payment_status
        +array payment_details_json
        +datetime paid_at
        +isPaid() bool
    }

    class Invoice {
        +int id
        +int booking_id
        +string invoice_number
        +int total_amount
    }

    class Review {
        +int id
        +int booking_id
        +int rating
        +string comment
        +bool is_published
    }

    class BookingStatusHistory {
        +int id
        +int booking_id
        +BookingStatus status
        +string note
    }

    class SiteContent {
        +int id
        +string section
        +string title
        +text description
        +array data
    }

    class SiteGallery {
        +int id
        +string caption
        +string image_path
        +int sort_order
        +bool is_active
        +imageUrl() string
    }

    class BookingService {
        +createBooking(data) Booking
        +confirmPayment(orderId, payload) Booking
    }

    class AvailabilityService {
        +isAvailable(roomId, start, end) bool
    }

    class PaymentService {
        +availableMethods() array
        +createCharge(payment, method, cardToken) array
        +handleWebhook(payload) array
        +checkStatusFromMidtrans(payment) array
    }

    class InvoiceService {
        +ensureForBooking(booking) Invoice
    }

    User "1" -- "0..1" Customer : memiliki
    Customer "1" -- "0..*" Booking : membuat
    RoomCategory "1" -- "0..*" Room : mengelompokkan
    RoomCategory "1" -- "0..*" Package : menyediakan
    Room "1" -- "0..*" Gallery : memiliki foto
    Room "1" -- "0..*" ScheduleBlock : memiliki jadwal blok
    Room "1" -- "0..*" Booking : dipesan
    Room "0..*" -- "0..*" Facility : memiliki fasilitas
    Booking "1" -- "1" Payment : memiliki
    Booking "1" -- "0..1" Invoice : memiliki
    Booking "1" -- "0..1" Review : dapat memiliki
    Booking "1" -- "1..*" BookingDetail : memiliki item
    Booking "1" -- "0..*" BookingStatusHistory : memiliki riwayat
    Package "1" -- "0..*" BookingDetail : dipilih dalam

    BookingService ..> Booking : mengelola
    BookingService ..> AvailabilityService : mengecek
    BookingService ..> Payment : membuat
    BookingService ..> InvoiceService : membuat invoice
    PaymentService ..> Payment : memperbarui
    PaymentService ..> Midtrans : berkomunikasi
    Midtrans --o PaymentService : webhook

    class Midtrans {
        <<external>>
        +createCharge(params)
        +sendWebhook(payload)
    }
```

## 6. ERD - Entity Relationship Diagram

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string phone UK
        string password
        string role
        boolean is_active
        timestamp email_verified_at
        string google_id
    }

    CUSTOMERS {
        bigint id PK
        bigint user_id FK
        string name
        string email UK
        string phone
        string identity_no
        string city
    }

    ROOM_CATEGORIES {
        bigint id PK
        string name
        string slug UK
        enum scheme
        text description
        string icon
        boolean is_active
    }

    ROOMS {
        bigint id PK
        bigint room_category_id FK
        string name
        string code UK
        integer capacity_min
        integer capacity_max
        integer base_price
        decimal size_sqm
        text description
        string thumbnail
        boolean is_active
    }

    FACILITIES {
        bigint id PK
        string name
        string icon
        string category
    }

    FACILITY_ROOM {
        bigint room_id PK,FK
        bigint facility_id PK,FK
    }

    PACKAGES {
        bigint id PK
        bigint room_category_id FK
        string name
        enum type
        string unit
        integer price
        text description
        boolean is_active
    }

    GALLERIES {
        bigint id PK
        bigint room_id FK
        string image_url
        string caption
        integer order_no
    }

    SCHEDULE_BLOCKS {
        bigint id PK
        bigint room_id FK
        bigint blocked_by_user_id FK
        datetime start_at
        datetime end_at
        string reason
    }

    BOOKINGS {
        bigint id PK
        string booking_code UK
        bigint customer_id FK
        bigint room_id FK
        enum status
        integer total_amount
        integer down_payment
        integer remaining_amount
        text notes
        datetime expires_at
        datetime check_in_at
        datetime check_out_at
        date start_date
        date end_date
        string session_type
        integer duration_hours
        string table_arrangement
        integer number_of_days
        json booking_details
    }

    BOOKING_DETAILS {
        bigint id PK
        bigint booking_id FK
        bigint package_id FK
        string item_type
        integer unit_price
        integer quantity
        integer subtotal
        string time_slot_label
    }

    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        string order_id UK
        integer amount
        string payment_type
        enum payment_status
        string snap_token
        json payment_details_json
        datetime paid_at
    }

    INVOICES {
        bigint id PK
        bigint booking_id FK
        bigint payment_id FK
        string invoice_number UK
        string pdf_path
        timestamp issued_at
    }

    REVIEWS {
        bigint id PK
        bigint booking_id FK
        bigint customer_id FK
        tinyint rating
        text comment
        boolean is_published
    }

    BOOKING_STATUS_HISTORIES {
        bigint id PK
        bigint booking_id FK
        bigint changed_by_user_id FK
        string from_status
        string to_status
        text reason
    }

    SITE_CONTENTS {
        bigint id PK
        string section UK
        string title
        text description
        string image_path
        json data
    }

    SITE_GALLERIES {
        bigint id PK
        string caption
        string image_path
        integer sort_order
        boolean is_active
    }

    NOTIFICATIONS {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data
        timestamp read_at
    }

    USERS ||--o| CUSTOMERS : memiliki
    ROOM_CATEGORIES ||--o{ ROOMS : mengelompokkan
    ROOM_CATEGORIES ||--o{ PACKAGES : menyediakan
    ROOMS ||--o{ GALLERIES : memiliki
    ROOMS ||--o{ SCHEDULE_BLOCKS : diblokir
    USERS o|--o{ SCHEDULE_BLOCKS : membuat
    ROOMS }o--o{ FACILITIES : "memiliki melalui"
    ROOMS ||--o{ FACILITY_ROOM : memiliki
    FACILITIES ||--o{ FACILITY_ROOM : digunakan
    CUSTOMERS ||--o{ BOOKINGS : membuat
    ROOMS ||--o{ BOOKINGS : dipesan
    BOOKINGS ||--o{ BOOKING_DETAILS : memiliki
    PACKAGES ||--o{ BOOKING_DETAILS : dipilih
    BOOKINGS ||--|| PAYMENTS : memiliki
    BOOKINGS o|--o| INVOICES : memiliki
    PAYMENTS o|--o| INVOICES : menghasilkan
    CUSTOMERS ||--o{ REVIEWS : menulis
    BOOKINGS o|--o| REVIEWS : dinilai
    BOOKINGS ||--o{ BOOKING_STATUS_HISTORIES : memiliki
    USERS o|--o{ BOOKING_STATUS_HISTORIES : mengubah
    USERS o|--o{ NOTIFICATIONS : menerima
```
