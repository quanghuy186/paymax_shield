<?php
    class SiteRulerController{
        protected $domain;
        protected $redirect;
        protected $model;


        public function __construct()
        {
            $this->domain = new Domain();
            $this->redirect = new Redirect();
            $this->model = new SiteRuler();

        }

        public function index(){
            $domains = $this->domain->all();
            $redirects = $this->redirect->all();
            $links = $this->model->all();
            
            include('views/admin/siteRuler/index.php');
        }

        public function store(){
            $rs = $this->model->save();
            header('Location: index.php?c=siteRuler');
        }

        public function edit(){
            $id = $_GET['id'];
            $currentSiteRuler = $this->model->getId($id);
            $domains = $this->domain->all();
            $redirects = $this->redirect->all();
            $siteRuler = $this->model->find($id);

            include('views/admin/siteRuler/edit.php');
        }

        public function update(){
            $id = $_GET['id'];
            $rs = $this->model->upgrade($id);
        }

        public function delete() {
            $store_id = $_GET['store_id'] ?? null;
            $store_redirect_id = $_GET['store_redirect_id'] ?? null;
        
            if ($store_id && $store_redirect_id) {
                $this->model->deleteRedirect($store_id, $store_redirect_id);
                header('Location: index.php?c=siteRuler&a=index');
            }
        }
        
        
    }
?>