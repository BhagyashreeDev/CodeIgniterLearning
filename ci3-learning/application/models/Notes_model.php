<?php
    class Notes_model extends CI_Model {
        public function __construct() {
            $this->load->database();
        }

        public function get_notes($slug=FALSE) {
            if($slug === FALSE) {
                $query = $this->db->get('notes');
                return $query->result_array();
            }
            $query = $this->db->get_where('notes', array('slug'=>$slug));
            return $query->row_array();
        }

    // Insert a new note into the 'notes' table
    public function set_note()
    {
        // Load url helper for url_title()
        $this->load->helper('url');

        // Build a URL-friendly slug from the submitted title
        $slug = url_title($this->input->post('title'), 'dash', TRUE);

        // Map table column names => submitted form values
        $data = array(
            'title' => $this->input->post('title'),
            'slug'  => $slug,
            'body'  => $this->input->post('body')
        );

        // Run INSERT INTO notes (...) VALUES (...)
        return $this->db->insert('notes', $data);
    }

    public function get_note_by_id($id) {
        $query = $this->db->get_where('notes', array('id'=>$id));
        return $query->row_array();
    }

    public function update_note($id) {
        $this->load->helper('url');
        $slug = url_title($this->input->post('title'), 'dash', TRUE);
        
        $data = array(
            'title'=>$title->input->post('title'),
            'slug'=>$slug,
            'body'=>$this->input->post('body')
        );

        $this->db->where('id', $id);
        return $this->db->update('notes', $data);
    }

    }
?>