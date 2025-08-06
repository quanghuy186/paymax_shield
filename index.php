<?php
ini_set('session.gc_maxlifetime', 2592000);
ini_set('session.cookie_lifetime', 2592000);
session_start();

ini_set('display_errors', '1');
ini_set('error_reporting', E_ALL);

require "config/config.php";
include('config/DB.php');

include("controller/HomeController.php");
include("controller/LoginController.php");
include("controller/LogoutController.php");
include("controller/AccountController.php");
include("model/Login.php");
include("model/LogOut.php");
include("model/Account.php");
include("model/Redirect.php");
include("model/Domain.php");
include("model/SiteRuler.php");
include("model/AccountRuler.php");
include("model/Paypal.php");
include("model/LogPayment.php");
include("model/LogDetail.php");
include("model/StoreUse.php");
include("model/PaypalGroup.php");
include("model/TelegramGroup.php");
include("model/BalanceChange.php");
include("model/PaypalSearch.php");
include("model/StoreRedirectSearch.php");
include("controller/DomainController.php");
include("controller/RedirectController.php");
include("controller/PaypalController.php");
include("controller/PaypalGroupController.php");
include("controller/LogPaymentController.php");
include("controller/SiteRulerController.php");
include("controller/AccountRulerController.php");
include("controller/LogDetailController.php");
include("controller/StoreUseController.php");
include("controller/TelegramGroupController.php");
include("controller/BalanceChangeController.php");
include("controller/PaypalSearchController.php");
include("controller/StoreRedirectSearchController.php");

$c = isset($_GET['c']) ? $_GET['c'] : 'login';
$a = isset($_GET['a']) ? $_GET['a'] : 'index';

if (!isset($_SESSION['name']) || !isset($_SESSION['user_id'])) {
$c = 'login';
$a = 'xlLogin';
}

$controller = ucfirst($c) . "Controller";
$action = $a;
$co = new $controller;
switch ($action) {
    case "index":
        $co->$action();
        break;
    case "add":
        $co->$action();
        break;
    case "edit":
        $co->$action();
        break;
    case "logout":
        $co->$action();
        break;
    case "xlLogin":
        $co->$action();
        break;
    case "store":
        $co->$action();
        break;
    case "update":
        $co->$action();
        break;
    case "delete":
        $co->$action();
        break;
    case "changePass":
        $co->$action();
        break;
    case "process_pass":
        $co->$action();
        break;
    case "getAllRedirect":
        $co->$action();
        break;
    case "search":
        $co->$action();
        break;
    case "search_log":
        $co->$action();
        break;
    case "report":
        $co->$action();
        break;
    case "chart":
        $co->$action();
        break;
    case "search_status":
        $co->$action();
        break;
    case "updateStatus":
        $co->$action();
        break;
    case "reportThisMonth":
        $co->$action();
        break;
    case "chartThisMonth":
        $co->$action();
        break;
    case "this_month":
        $co->$action();
        break;
    case "last_month":
        $co->$action();
        break;
    case "chartLastMonth":
        $co->$action();
        break;
    case "chartYear":
        $co->$action();
        break;
    case "year":
        $co->$action();
        break;
    case "fetchAccountsByGroup":
        $co->$action();
        break;
    case "fetchAllAccounts":
        $co->$action();
        break;
    case "upgrade":
        $co->$action();
        break;
}