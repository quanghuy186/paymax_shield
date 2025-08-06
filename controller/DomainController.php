<?php
class DomainController
{
    protected $model;

    public function __construct()
    {
        $this->model = new Domain();
    }

    public function index()
    {
        $domains = $this->model->all();
        include('views/admin/domain/index.php');
    }

    public function add()
    {

        include('views/admin/domain/add.php');
    }

    public function store()
    {
        if (!empty($_POST['domain_name']) && !empty($_POST['consumer_key']) && !empty($_POST['consumer_secret'])) {
            $rs = $this->model->save();
        } else {
            include('views/admin/domain/add.php');
        }
    }

    public function update()
    {
        $id = $_GET['id'];
        $rs = $this->model->upgrade($id);
    }

    public function edit()
    {
        $id = $_GET['id'];
        $domain = $this->model->find($id);
        include('views/admin/domain/edit.php');
    }

    public function delete()
    {
        $id = (int) $_GET['id'];
        if ($this->model->destroy($id)) {
            header("Location: index.php?c=domain");
        }
    }
}