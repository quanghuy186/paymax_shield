<?php
class StoreRedirectSearch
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
    public function search()
    {
        $domain_name = isset($_GET['domain_name']) && $_GET['domain_name'] !== '' ? $_GET['domain_name'] : null;

        $sql = "SELECT s.domain_name AS 'domain_name', GROUP_CONCAT(DISTINCT pa.paypal_email SEPARATOR '\n ') AS 'paypal_email', stores_redirect.domain_name AS 'store_redirect_name'
        FROM 
            payment_log AS pl
        JOIN 
            paypal_accounts AS pa ON pa.id = pl.paypal_accout_id
        JOIN 
            stores_redirect ON stores_redirect.id = pl.store_redirect_id
        JOIN 
            stores AS s ON s.id = pl.store_id
        WHERE 
            stores_redirect.domain_name LIKE :domain_name  AND (pl.status = 1 OR pl.status = 2 OR pl.status = 4 OR pl.status = 6)
        GROUP BY 
        s.domain_name,
        stores_redirect.domain_name
        ";

        $stmt = $this->conn->prepare($sql);
        $domain_name_param = $domain_name ? '%' . $domain_name . '%' : '';

        $stmt->bindParam(':domain_name', $domain_name_param, PDO::PARAM_STR);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}