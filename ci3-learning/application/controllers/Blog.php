<?php
class Blog extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("blog_model");
    }

    public function index() {
        echo "Hi Hello World";
        $array = array('Name'=>'PHP Coding', 'Work'=>'Learnning PHP');
        // echo "<br>";
        // print_r($array);
        // echo "<br>";

        $this->load->helper("test");
        clean($array);

        $this->load->library("custom");
        $this->custom->sum();

        $data['todo_list'] = array('Clean House', 'Call Mom', 'Run Errands');

        $data["title"] = "My Real title";
        $data["heading"] = "My Real heading";

        $data["all-entries"] = $this->blog_model->index();

        $data['entries'] = $this->blog_model->get_last_ten_entries();
        $this->load->view('blogview', $data);
    }

    public function comments($name, $topic) {
        echo "I have new comments <br> from $name on topic: $topic. <br>";
    }

    public function _remap($method, $params=array()) {
        if(method_exists($this, $method)) {
            echo "I am in _remap<br>";
            return call_user_func_array([$this, $method], $params);
        } else {
            $this->index();
        }
    }

    private function _utility() {
        echo "I am private";
    }
}

?>