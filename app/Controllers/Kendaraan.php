<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Kendaraan extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function index()
    {
        return view('kendaraan');
    }

    public function create_ajax()
    {
        $data = $this->request->getPost();

        if (!isset($data['no_kendaraan'])) {
            return $this->response->setJSON(['status' => false, 'message' => 'Nomor Kendaraan wajib diisi.']);
        }
        
        $arrayKendaraan = [
            'no_kendaraan' => $data['no_kendaraan'],
            'lat' => $data['lat'],
            'lon' => $data['lon'],
            'keterangan' => $data['keterangan'],
        ];
        $insert = $this->db->table('kendaraan')->insert($arrayKendaraan);
        
        if ($insert === false) {
            return $this->response->setJSON(['status' => false, 'message' => 'Gagal menyimpan data kendaraan.']);
        }

        return $this->response->setJSON(['status' => true, 'message' => 'Data kendaraan berhasil disimpan.', 'data' => $arrayKendaraan]);
    }

    public function list_ajax()
    {
        $kendaraan = $this->db->table('kendaraan')->get()->getResultArray();
        if (empty($kendaraan)) {
            return $this->response->setJSON(['status' => false, 'message' => 'Tidak ada data kendaraan.', 'data' => []]);
        }
        return $this->response->setJSON(['status' => true, 'data' => $kendaraan]);
    }

    public function delete_ajax()
    {
        $data = $this->request->getPost();
        if (!isset($data['id'])) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID kendaraan wajib diisi.']);
        }

        $delete = $this->db->table('kendaraan')->delete(['id' => $data['id']]);
        if ($delete === false) {
            return $this->response->setJSON(['status' => false, 'message' => 'Gagal menghapus data kendaraan.']);
        }

        return $this->response->setJSON(['status' => true, 'message' => 'Data kendaraan berhasil dihapus.']);
    }

    public function update_ajax()
    {
        $data = $this->request->getPost();
        if (!isset($data['id'])) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID kendaraan wajib diisi.']);
        }

        $arrayKendaraan = [
            'no_kendaraan' => $data['no_kendaraan'],
            'lat' => $data['lat'],
            'lon' => $data['lon'],
            'keterangan' => $data['keterangan'],
        ];

        $update = $this->db->table('kendaraan')->update($arrayKendaraan, ['id' => $data['id']]);
        if ($update === false) {
            return $this->response->setJSON(['status' => false, 'message' => 'Gagal memperbarui data kendaraan.']);
        }

        return $this->response->setJSON(['status' => true, 'message' => 'Data kendaraan berhasil diperbarui.', 'data' => $arrayKendaraan]);
    }

    public function read_ajax()
    {
        $data = $this->request->getGet();
        if (!isset($data['id'])) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID kendaraan wajib diisi.']);
        }

        $kendaraan = $this->db->table('kendaraan')->getWhere(['id' => $data['id']])->getRowArray();
        if (empty($kendaraan)) {
            return $this->response->setJSON(['status' => false, 'message' => 'Data kendaraan tidak ditemukan.']);
        }

        return $this->response->setJSON(['status' => true, 'data' => $kendaraan]);
    }
}
