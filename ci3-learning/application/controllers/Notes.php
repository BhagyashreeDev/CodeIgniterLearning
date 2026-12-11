<?php
class Notes extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('notes_model');
        $this->load->helper('url_helper');
    }

    public function index() {
        $data['notes'] = $this->notes_model->get_notes();
        $data['title'] = 'My Notes';

        $this->load->view('templates/header', $data);
        $this->load->view('notes/index', $data);
        $this->load->view('templates/footer');
    }

    public function view($slug=NULL) {
        $data['note'] = $this->notes_model->get_notes($slug);
        if(empty($data['note'])) {
            show_404();
        }
        $data['title'] = $data['note']['title'];
        $this->load->view('templates/header', $data);
        $this->load->view('notes/view', $data);
        $this->load->view('templates/footer');
    }

    // Show the Create Note form and handle form submission
    public function create()
    {
        $this->load->helper('form');
        $this->load->library('form_validation');

        $data['title'] = 'Create a Note';

        // Set validation rules: (input_name, human_label, rule)
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('body', 'Body', 'required');

        if ($this->form_validation->run() === FALSE)
        {
            // First load OR validation failed -> show the form
            $this->load->view('templates/header', $data);
            $this->load->view('notes/create');
            $this->load->view('templates/footer');
        }
        else
        {
            // Validation passed -> save to DB and redirect back to /notes
            $this->notes_model->set_note();
            redirect('notes');
        }
    }

    public function edit($id=NULL) {
        $data['note'] = $this->notes_model->get_note_by_id($id);

        if(empty($data['note'])) {
            show_404();
        } 
        $this->load->helper('form');
        $this->load->library('form_validation');

        $data['title'] = 'Edit Note';

        $this->form_validation->set_rules('title', 'Enter the Title', 'required');
        $this->form_validation->set_rules('body', 'Enter the Body', 'required');

        if($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('notes/edit', $data);
            $this->load->view('templates/footer');
        } else {
            $this->notes_model->update_notes($id);
            redirect('notes');
        }
    }
}

?>