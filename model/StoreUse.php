<?php
class StoreUse
{
    public $conn;
    public function __construct()
    {
        $db = new DB(SERVER_NAME, USERNAME, PASSWORD, DB_NAME);

        $this->conn = $db->connect();
        if (!$this->conn) {
            throw new Exception("Failed to connect to the database.");
        }
    }

    public function paypal_email()
    {
        $sql = "SELECT DISTINCT pl.store_id, s.domain_name AS store_domain_name, sr.domain_name AS store_redirect_domain_name, pa.paypal_email
            FROM payment_log pl
            JOIN stores s ON pl.store_id = s.id
            JOIN stores_redirect sr ON pl.store_redirect_id = sr.id
            JOIN paypal_accounts pa ON pl.paypal_accout_id = pa.id
            WHERE (status = 1 OR status = 2 OR status = 4 OR status = 6)
            ORDER BY pl.store_id, pa.paypal_email, sr.domain_name;
        ";

        $stm = $this->conn->prepare($sql);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function store()
    {
        $sql = "SELECT * FROM stores";
        $stm = $this->conn->prepare($sql);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search()
    { 
        $store_id = isset($_GET['store_id']) && $_GET['store_id'] !== '' ? $_GET['store_id'] : null;

        $sql = "SELECT DISTINCT pl.store_id, s.domain_name AS store_domain_name,sr.domain_name AS store_redirect_domain_name,pa.paypal_email
            FROM payment_log pl
            JOIN stores s ON pl.store_id = s.id
            JOIN stores_redirect sr ON pl.store_redirect_id = sr.id
            JOIN paypal_accounts pa ON pl.paypal_accout_id = pa.id
            WHERE (:store_id IS NULL OR pl.store_id = :store_id) AND (status = 1 OR status = 2 OR status = 4 OR status = 6)
            ORDER BY pl.store_id, pa.paypal_email, sr.domain_name;
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':store_id', $store_id, $store_id !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}