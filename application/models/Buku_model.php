<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Buku
 */
class Buku_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get total books
     */
    public function count_all_books($search = '') {
        $this->db->select('COUNT(DISTINCT judul_utama) as total');
        $this->db->from('buku');
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('LOWER(judul_utama)', strtolower($search));
            $this->db->or_like('LOWER(nama_pengarang)', strtolower($search));
            $this->db->or_like('LOWER(nama_penerbit)', strtolower($search));
            $this->db->or_like('LOWER(id_barcode)', strtolower($search));
            $this->db->group_end();
        }
        $query = $this->db->get();
        $result = $query->row();
        return $result->total;
    }

    /**
     * Get books with pagination
     */
    public function get_books($limit, $offset, $search = '') {
        // Use subquery to get unique books
        $this->db->select('b1.judul_utama, b1.nama_pengarang, b1.deskripsi, b1.tahun_terbit, b1.file_fotobuku, b1.id');
        $this->db->from('buku b1');
        $this->db->where('b1.id = (SELECT MIN(b2.id) FROM buku b2 WHERE b2.judul_utama = b1.judul_utama)');
        
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('LOWER(b1.judul_utama)', strtolower($search));
            $this->db->or_like('LOWER(b1.nama_pengarang)', strtolower($search));
            $this->db->or_like('LOWER(b1.deskripsi)', strtolower($search));
            $this->db->or_like('LOWER(b1.id_barcode)', strtolower($search));
            $this->db->group_end();
        }
        
        $this->db->order_by('b1.id', 'ASC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get book by ID
     */
    public function get_book_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('buku');
        return $query->row();
    }

    /**
     * Get book by barcode
     */
    public function get_book_by_barcode($barcode) {
        $this->db->where('id_barcode', $barcode);
        $query = $this->db->get('buku');
        return $query->row();
    }

    /**
     * Get books by same title (for copies)
     */
    public function get_copies_by_title($judul_utama) {
        $this->db->where('judul_utama', $judul_utama);
        $this->db->order_by('id_barcode', 'ASC');
        $query = $this->db->get('buku');
        return $query->result();
    }

    /**
     * Count copies by title
     */
    public function count_copies_by_title($judul_utama) {
        $this->db->where('judul_utama', $judul_utama);
        return $this->db->count_all_results('buku');
    }

    /**
     * Get total available books by title
     */
    public function count_available_by_title($judul_utama) {
        // Semua buku dianggap tersedia untuk sementara
        return $this->count_copies_by_title($judul_utama);
    }

    /**
     * Get barcode data with search and pagination
     */
    public function get_barcode_data($judul_utama, $limit, $offset, $search = '') {
        $this->db->select('id, id_barcode, nama_lokasi, lokasi_rak, nama_penerbit, tahun_terbit');
        $this->db->from('buku');
        $this->db->where('judul_utama', $judul_utama);
        
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('LOWER(id_barcode)', strtolower($search));
            $this->db->or_like('LOWER(nama_lokasi)', strtolower($search));
            $this->db->or_like('LOWER(lokasi_rak)', strtolower($search));
            $this->db->group_end();
        }
        
        $this->db->order_by('id_barcode', 'ASC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $results = $query->result();
        
        // Add row numbers and status
        $data = array();
        $no = $offset + 1;
        foreach ($results as $row) {
            $data[] = array(
                'no' => $no,
                'id_barcode' => $row->id_barcode,
                'nama_lokasi' => $row->nama_lokasi,
                'lokasi_rak' => $row->lokasi_rak,
                'nama_penerbit' => $row->nama_penerbit,
                'tahun_terbit' => $row->tahun_terbit,
                'status' => 'Tersedia' // Default status
            );
            $no++;
        }
        
        return $data;
    }

    /**
     * Count barcode data with search
     */
    public function count_barcode_data($judul_utama, $search = '') {
        $this->db->where('judul_utama', $judul_utama);
        
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('LOWER(id_barcode)', strtolower($search));
            $this->db->or_like('LOWER(nama_lokasi)', strtolower($search));
            $this->db->or_like('LOWER(lokasi_rak)', strtolower($search));
            $this->db->group_end();
        }
        
        return $this->db->count_all_results('buku');
    }

    /**
     * Get related books
     */
    public function get_related_books($current_id, $author, $limit = 3) {
        $this->db->select('id, judul_utama, nama_pengarang, file_fotobuku');
        $this->db->from('buku');
        $this->db->where('id !=', $current_id);
        
        if (!empty($author)) {
            $this->db->like('nama_pengarang', $author);
        }
        
        $this->db->order_by('RANDOM()');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }
}