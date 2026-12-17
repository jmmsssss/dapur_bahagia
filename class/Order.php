<?php
/**
 * Child Class Order (extends Database)
 * Mengelola pesanan Online & Walk-in, item pesanan, bukti transfer, dan pembaruan pesanan oleh Owner.
 */

require_once __DIR__ . '/Database.php';

class Order extends Database
{
    public const STATUS_PENDING = 'Menunggu Konfirmasi';
    public const STATUS_UNPAID  = 'Belum Bayar';
    public const STATUS_DONE    = 'Selesai';

    public const TYPE_ONLINE    = 'Online';
    public const TYPE_WALKIN    = 'Walk-in';

    public const ONGKIR_SIDOARJO = 10000;

    private $statusChecked = false;

    public function __construct(?PDO $externalConn = null)
    {
        parent::__construct($externalConn);
        $this->ensureStatusEnumSupportsDone();
    }

    /**
     * Sinkronisasi otomatis skema ENUM kolom orders.status bila database masih memakai 'Lunas & Selesai'.
     */
    private function ensureStatusEnumSupportsDone(): void
    {
        if ($this->statusChecked || !$this->conn) {
            return;
        }
        $this->statusChecked = true;

        try {
            $stmt = $this->conn->query("SHOW COLUMNS FROM `" . self::TABLE_ORDERS . "` LIKE 'status'");
            $col  = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
            $type = (string) ($col['Type'] ?? '');

            if ($type !== '' && strpos($type, 'Lunas & Selesai') !== false) {
                $this->conn->exec(
                    "ALTER TABLE `" . self::TABLE_ORDERS . "` MODIFY COLUMN `status` ENUM('Menunggu Konfirmasi', 'Belum Bayar', 'Lunas & Selesai', 'Selesai') NOT NULL DEFAULT 'Belum Bayar'"
                );
                $this->conn->exec(
                    "UPDATE `" . self::TABLE_ORDERS . "` SET `status` = 'Selesai' WHERE `status` = 'Lunas & Selesai'"
                );
                $this->conn->exec(
                    "ALTER TABLE `" . self::TABLE_ORDERS . "` MODIFY COLUMN `status` ENUM('Menunggu Konfirmasi', 'Belum Bayar', 'Selesai') NOT NULL DEFAULT 'Belum Bayar'"
                );
            } elseif ($type !== '' && strpos($type, "'Selesai'") === false) {
                $this->conn->exec(
                    "ALTER TABLE `" . self::TABLE_ORDERS . "` MODIFY COLUMN `status` ENUM('Menunggu Konfirmasi', 'Belum Bayar', 'Selesai') NOT NULL DEFAULT 'Belum Bayar'"
                );
            }
        } catch (Throwable $e) {
            error_log('[Dapur Bahagia] ensureStatusEnumSupportsDone: ' . $e->getMessage());
        }
    }

    public function getValidStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_UNPAID,
            self::STATUS_DONE,
        ];
    }

    public function getValidPaymentOptions(): array
    {
        return [
            'Transfer',
            'COD',
        ];
    }

    public function normalizePaymentStatus(string $pembayaran): string
    {
        if (stripos($pembayaran, 'transfer') !== false) {
            return 'Transfer';
        }
        return 'COD';
    }

    public function normalizeStatus(string $status): string
    {
        if ($status === 'Lunas & Selesai') {
            return self::STATUS_DONE;
        }
        if ($status === 'Belum Dibayar') {
            return self::STATUS_UNPAID;
        }
        return $status;
    }

    public function getStatusTextClass(string $status): string
    {
        $norm = $this->normalizeStatus($status);
        if ($norm === self::STATUS_UNPAID) {
            return 'text-[#F87171]';
        }
        if ($norm === self::STATUS_DONE) {
            return 'text-[#4ADE80]';
        }
        return 'text-[#F5B041]';
    }

    private function formatOrderItem(array $it): array
    {
        return [
            'id'      => (int) $it['id'],
            'menu_id' => $it['menu_id'] !== null ? (int) $it['menu_id'] : null,
            'menu'    => (string) $it['menu_nama'],
            'varian'  => (string) $it['varian_nama'],
            'qty'     => (int) $it['qty'],
            'harga'   => (int) $it['harga'],
        ];
    }

    private function hydrateOrder(array $order, array $items): array
    {
        $subtotal = 0;
        foreach ($items as $it) {
            $subtotal += ((int) ($it['qty'] ?? 0)) * ((int) ($it['harga'] ?? 0));
        }

        $order['id']      = (int) $order['id'];
        $order['ongkir']  = (int) $order['ongkir'];
        $order['user_id'] = $order['user_id'] !== null ? (int) $order['user_id'] : null;
        $order['items']   = $items;
        $order['total']   = $subtotal + $order['ongkir'];
        return $order;
    }

    /**
     * Ambil daftar pesanan beserta detail itemnya tanpa N+1 / full-table over-fetch.
     */
    public function getAllWithItems(
        string $status = 'all',
        string $search = '',
        ?int $userIdFilter = null,
        bool $excludeUnpaid = false,
        int $limit = 0
    ): array {
        $conditions = [];
        $params     = [];

        if ($userIdFilter !== null) {
            $conditions[] = 'o.`user_id` = ?';
            $params[]     = $userIdFilter;
        }
        if ($excludeUnpaid) {
            $conditions[] = 'o.`status` != ?';
            $params[]     = self::STATUS_UNPAID;
        }
        if ($status !== '' && $status !== 'all') {
            $conditions[] = 'o.`status` = ?';
            $params[]     = $status;
        }

        $q = trim($search);
        if ($q !== '') {
            $like         = '%' . $q . '%';
            $conditions[] = '(
                o.`kode` LIKE ? OR o.`pelanggan` LIKE ? OR o.`no_hp` LIKE ? OR
                o.`alamat` LIKE ? OR o.`area` LIKE ? OR o.`tipe` LIKE ? OR
                o.`pembayaran` LIKE ? OR o.`status` LIKE ? OR
                EXISTS (
                    SELECT 1 FROM `' . self::TABLE_ORDER_ITEMS . '` oi
                    WHERE oi.`order_id` = o.`id` AND (oi.`menu_nama` LIKE ? OR oi.`varian_nama` LIKE ?)
                )
            )';
            array_push($params, $like, $like, $like, $like, $like, $like, $like, $like, $like, $like);
        }

        $sql = 'SELECT o.* FROM `' . self::TABLE_ORDERS . '` o';
        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY o.`id` DESC';

        if ($limit > 0) {
            $sql     .= ' LIMIT ?';
            $params[] = $limit;
        }

        $stmt = $this->conn->prepare($sql);
        $this->bindValues($stmt, $params);
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        if (empty($orders)) {
            return [];
        }

        $orderIds = [];
        foreach ($orders as $o) {
            $orderIds[] = (int) $o['id'];
        }
        $placeholders = implode(', ', array_fill(0, count($orderIds), '?'));
        $itemStmt     = $this->conn->prepare(
            'SELECT * FROM `' . self::TABLE_ORDER_ITEMS . '` WHERE `order_id` IN (' . $placeholders . ') ORDER BY `id` ASC'
        );
        $this->bindValues($itemStmt, $orderIds);
        $itemStmt->execute();
        $rawItems = $itemStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $itemsByOrder = [];
        foreach ($rawItems as $it) {
            $itemsByOrder[(int) $it['order_id']][] = $this->formatOrderItem($it);
        }

        $result = [];
        foreach ($orders as $o) {
            $oid      = (int) $o['id'];
            $result[] = $this->hydrateOrder($o, $itemsByOrder[$oid] ?? []);
        }

        return $result;
    }

    /**
     * Ambil satu pesanan beserta item-nya.
     */
    public function getByIdWithItems(int $id): ?array
    {
        $order = $this->findById(self::TABLE_ORDERS, $id);
        if (!$order) {
            return null;
        }
        $rawItems = $this->select(self::TABLE_ORDER_ITEMS, ['order_id' => $id], 'id ASC');
        $items    = [];
        foreach ($rawItems as $it) {
            $items[] = $this->formatOrderItem($it);
        }
        return $this->hydrateOrder($order, $items);
    }

    /**
     * Buat kode pesanan unik tahan tabrakan berformat #DB-YYYYMMDD-XXXXXX.
     */
    protected function generateOrderCode(): string
    {
        $datePart = date('Ymd');
        $check    = $this->conn->prepare('SELECT 1 FROM `' . self::TABLE_ORDERS . '` WHERE `kode` = ? LIMIT 1');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $code = '#DB-' . $datePart . '-' . date('His') . rand(100, 999);
            $check->execute([$code]);
            if ($check->fetchColumn() === false) {
                return $code;
            }
        }

        return '#DB-' . $datePart . '-' . uniqid();
    }

    protected function formatWaktuSekarang(): string
    {
        $bulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $m = (int) date('n');
        return date('j') . ' ' . ($bulan[$m] ?? date('M')) . ', ' . date('H:i');
    }

    /**
     * Eksekusi insert pesanan dan item pesanan secara atomik (Online & Walk-in).
     */
    private function insertOrderTransaction(array $orderData, array $items): ?array
    {
        if (empty($items)) {
            return null;
        }

        try {
            $this->conn->beginTransaction();

            $orderId = $this->insert(self::TABLE_ORDERS, $orderData);
            if ($orderId === false) {
                $this->conn->rollBack();
                return null;
            }

            foreach ($items as $item) {
                $itemId = $this->insert(self::TABLE_ORDER_ITEMS, [
                    'order_id'    => (int) $orderId,
                    'menu_id'     => !empty($item['menu_id']) ? (int) $item['menu_id'] : null,
                    'menu_nama'   => (string) $item['menu_nama'],
                    'varian_nama' => (string) $item['varian_nama'],
                    'qty'         => max(1, (int) $item['qty']),
                    'harga'       => max(0, (int) $item['harga']),
                ]);
                if ($itemId === false) {
                    $this->conn->rollBack();
                    return null;
                }
            }

            $this->conn->commit();
            return $this->getByIdWithItems((int) $orderId);
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('[Dapur Bahagia] insertOrderTransaction failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Buat pesanan online dari checkout pelanggan & catat created_by/updated_by.
     */
    public function createOnlineOrder(int $userId, array $payload, array $cartItems): ?array
    {
        if (empty($cartItems)) {
            return null;
        }

        $metode     = ($payload['metode'] ?? 'transfer') === 'cod' ? 'cod' : 'transfer';
        $pelanggan  = trim((string) ($payload['pelanggan'] ?? 'Pelanggan'));
        $noHp       = trim((string) ($payload['no_hp'] ?? ''));
        $alamat     = trim((string) ($payload['alamat'] ?? ''));
        $catatan    = trim((string) ($payload['catatan'] ?? '-'));
        $status     = $metode === 'cod' ? self::STATUS_PENDING : self::STATUS_UNPAID;
        $pembayaran = $metode === 'cod' ? 'COD' : 'Transfer';

        $orderItems = [];
        foreach ($cartItems as $c) {
            $orderItems[] = [
                'menu_id'     => (int) ($c['menu_id'] ?? 0) ?: null,
                'menu_nama'   => (string) $c['menu_nama'],
                'varian_nama' => (string) $c['varian_nama'],
                'qty'         => max(1, (int) $c['qty']),
                'harga'       => max(0, (int) $c['harga_satuan']),
            ];
        }

        return $this->insertOrderTransaction([
            'kode'           => $this->generateOrderCode(),
            'user_id'        => $userId,
            'pelanggan'      => $pelanggan,
            'no_hp'          => $noHp,
            'alamat'         => $alamat,
            'area'           => 'Kabupaten Sidoarjo (Kurir Dapur Bahagia)',
            'tipe'           => self::TYPE_ONLINE,
            'pembayaran'     => $pembayaran,
            'waktu'          => $this->formatWaktuSekarang(),
            'status'         => $status,
            'catatan'        => $catatan !== '' ? $catatan : '-',
            'ongkir'         => self::ONGKIR_SIDOARJO,
            'bukti_transfer' => '',
            'created_by'     => $userId,
            'updated_by'     => $userId,
        ], $orderItems);
    }

    /**
     * Buat pesanan Walk-in langsung dari panel Owner.
     */
    public function createWalkinOrder(int $ownerId, array $payload): ?array
    {
        $pelanggan  = trim((string) ($payload['pelanggan'] ?? ''));
        $noHp       = trim((string) ($payload['no_hp'] ?? ''));
        $alamat     = trim((string) ($payload['alamat'] ?? ''));
        $menuId     = (int) ($payload['menu_id'] ?? 0);
        $menuNama   = trim((string) ($payload['menu_nama'] ?? 'Dimsum Mentai'));
        $varianNama = trim((string) ($payload['varian_nama'] ?? 'Reguler'));
        $harga      = max(0, (int) ($payload['harga'] ?? 0));
        $qty        = max(1, (int) ($payload['qty'] ?? 1));
        $status     = (string) ($payload['status'] ?? self::STATUS_DONE);
        $pembayaran = $this->normalizePaymentStatus((string) ($payload['pembayaran'] ?? 'COD'));
        $catatan    = trim((string) ($payload['catatan'] ?? ''));
        $proofPath  = trim((string) ($payload['bukti_transfer'] ?? ''));

        if ($pelanggan === '' || $noHp === '' || $alamat === '') {
            return null;
        }
        if (!in_array($status, $this->getValidStatuses(), true)) {
            $status = self::STATUS_DONE;
        }

        return $this->insertOrderTransaction([
            'kode'           => $this->generateOrderCode(),
            'user_id'        => null,
            'pelanggan'      => mb_substr($pelanggan, 0, 150),
            'no_hp'          => mb_substr($noHp, 0, 40),
            'alamat'         => $alamat,
            'area'           => 'Pesanan Walk-in',
            'tipe'           => self::TYPE_WALKIN,
            'pembayaran'     => $pembayaran,
            'waktu'          => $this->formatWaktuSekarang(),
            'status'         => $status,
            'catatan'        => $catatan !== '' ? $catatan : 'Pesanan walk-in langsung di tempat.',
            'ongkir'         => 0,
            'bukti_transfer' => $proofPath,
            'created_by'     => $ownerId,
            'updated_by'     => $ownerId,
        ], [[
            'menu_id'     => $menuId > 0 ? $menuId : null,
            'menu_nama'   => $menuNama,
            'varian_nama' => $varianNama,
            'qty'         => $qty,
            'harga'       => $harga,
        ]]);
    }

    /**
     * Perbarui status pesanan (oleh Owner) serta catat updated_by.
     */
    public function updateStatus(int $orderId, string $status, int $userId): bool
    {
        if (!in_array($status, $this->getValidStatuses(), true)) {
            return false;
        }
        $existing = $this->findById(self::TABLE_ORDERS, $orderId);
        if (!$existing) {
            return false;
        }

        try {
            return $this->update(self::TABLE_ORDERS, [
                'status'     => $status,
                'pembayaran' => $this->normalizePaymentStatus((string) ($existing['pembayaran'] ?? '')),
                'updated_by' => $userId,
            ], $orderId);
        } catch (Throwable $e) {
            error_log('[Dapur Bahagia] updateStatus failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Perbarui detail pesanan oleh Owner melalui prepared statement.
     */
    public function updateOrderByOwner(int $orderId, array $data, int $ownerId): bool
    {
        $existing = $this->findById(self::TABLE_ORDERS, $orderId);
        if (!$existing) {
            return false;
        }

        $status = trim((string) ($data['status'] ?? ''));
        if ($status === '') {
            $status = (string) ($existing['status'] ?? self::STATUS_PENDING);
        }
        $status = $this->normalizeStatus($status);
        if (!in_array($status, $this->getValidStatuses(), true)) {
            return false;
        }

        $pelanggan = trim((string) ($data['pelanggan'] ?? ''));
        $noHp      = trim((string) ($data['no_hp'] ?? ''));
        $alamat    = trim((string) ($data['alamat'] ?? ''));
        if ($pelanggan === '' || $noHp === '' || $alamat === '') {
            return false;
        }

        $waktu      = trim((string) ($data['waktu'] ?? ($existing['waktu'] ?? '')));
        $catatan    = trim((string) ($data['catatan'] ?? ($existing['catatan'] ?? '')));
        $pembayaran = $this->normalizePaymentStatus((string) ($data['pembayaran'] ?? ($existing['pembayaran'] ?? 'Transfer')));

        try {
            return $this->update(self::TABLE_ORDERS, [
                'pelanggan'  => mb_substr($pelanggan, 0, 150),
                'no_hp'      => mb_substr($noHp, 0, 40),
                'alamat'     => $alamat,
                'waktu'      => mb_substr($waktu, 0, 60),
                'status'     => $status,
                'pembayaran' => $pembayaran,
                'catatan'    => $catatan !== '' ? $catatan : '-',
                'updated_by' => $ownerId,
            ], $orderId);
        } catch (Throwable $e) {
            error_log('[Dapur Bahagia] updateOrderByOwner failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Unggah bukti pembayaran pelanggan dan ubah status menjadi Menunggu Konfirmasi.
     */
    public function attachPaymentProof(int $orderId, string $proofFilename, int $userId): bool
    {
        return $this->update(self::TABLE_ORDERS, [
            'status'         => self::STATUS_PENDING,
            'pembayaran'     => 'Transfer',
            'bukti_transfer' => $proofFilename,
            'updated_by'     => $userId,
        ], $orderId);
    }

    /**
     * Hapus pesanan oleh Owner beserta item terkait (ON DELETE CASCADE).
     */
    public function deleteOrder(int $orderId): ?array
    {
        $existing = $this->findById(self::TABLE_ORDERS, $orderId);
        if (!$existing) {
            return null;
        }
        if (!$this->delete(self::TABLE_ORDERS, $orderId)) {
            return null;
        }
        return $existing;
    }
}
