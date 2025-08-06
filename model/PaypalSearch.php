<?php
class PaypalSearch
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
        $paypal_email = isset($_GET['paypal_email']) && $_GET['paypal_email'] !== '' ? $_GET['paypal_email'] : null;

        $sql = "
        SELECT 
            s.domain_name AS 'domain_name',
            pa.paypal_email AS 'paypal_email',
            GROUP_CONCAT(DISTINCT stores_redirect.domain_name SEPARATOR '\n') AS 'store_redirect_name'
        FROM 

            payment_log AS pl 
        JOIN   paypal_accounts AS pa ON pa.id = pl.paypal_accout_id
        JOIN 
            stores_redirect ON stores_redirect.id = pl.store_redirect_id 
        JOIN 
            stores AS s ON s.id = pl.store_id
        WHERE pa.paypal_email LIKE :paypal_email AND (pl.status = 1 OR pl.status = 2 OR pl.status = 4 OR pl.status = 6)
        GROUP BY 
            pl.store_id, 
            pl.paypal_accout_id;

        ";

        $stmt = $this->conn->prepare($sql);
        $paypal_email_param = $paypal_email ? '%' . $paypal_email . '%' : '';

        $stmt->bindParam(':paypal_email', $paypal_email_param, PDO::PARAM_STR);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}