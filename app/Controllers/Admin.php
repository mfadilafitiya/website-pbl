<?php

namespace App\Controllers;

use App\Models\SekolahModel;

class Admin extends BaseController
{

    // =========================
    // AMBIL DATA ADMIN
    // =========================

    private function adminData()
    {
        $db = \Config\Database::connect();

        return $db->table('users')
                  ->where('id', 1)
                  ->get()
                  ->getRowArray();
    }

    // =========================
    // DASHBOARD
    // =========================

    public function dashboard()
    {
        $model = new SekolahModel();

        $data['sekolah'] = $model
            ->orderBy('id', 'DESC')
            ->findAll();

        $data['user'] = $this->adminData();

        return view('admin/dashboard', $data);
    }

    // =========================
    // PETA
    // =========================

    public function peta()
    {
        $model = new SekolahModel();

        $data['sekolah'] = $model->findAll();

        $data['user'] = $this->adminData();

        return view('admin/peta', $data);
    }

    // =========================
    // DATA SEKOLAH
    // =========================

    public function dataSekolah()
    {
        $model = new SekolahModel();

        $data['sekolah'] = $model->findAll();

        $data['user'] = $this->adminData();

        return view('admin/data_sekolah', $data);
    }

    // =========================
    // TAMBAH SEKOLAH
    // =========================

    public function tambahSekolah()
    {
        return view('admin/tambah_sekolah', [
            'user' => $this->adminData()
        ]);
    }

    // =========================
    // SIMPAN SEKOLAH
    // =========================

    public function simpanSekolah()
    {
        $model = new SekolahModel();

        // FOTO SEKOLAH

        $foto = $this->request->getFile('foto');

        $namaFoto = '';

        if($foto && $foto->isValid()){

            $namaFoto = $foto->getRandomName();

            $foto->move('uploads/sekolah/', $namaFoto);

        }

        $model->save([

            'nama_sekolah' => $this->request->getPost('nama_sekolah'),

            'npsn' => $this->request->getPost('npsn'),

            'jenjang' => $this->request->getPost('jenjang'),

            'status' => $this->request->getPost('status'),

            'kecamatan' => $this->request->getPost('kecamatan'),

            'kelurahan' => $this->request->getPost('kelurahan'),

            'alamat' => $this->request->getPost('alamat'),

            'latitude' => $this->request->getPost('latitude'),

            'longitude' => $this->request->getPost('longitude'),

            'telepon' => $this->request->getPost('telepon'),

            'email' => $this->request->getPost('email'),

            'website' => $this->request->getPost('website'),

            'akreditasi' => $this->request->getPost('akreditasi'),

            'foto' => $namaFoto

        ]);

        return redirect()->to('/admin/data-sekolah');
    }

    // =========================
    // EDIT SEKOLAH
    // =========================

    public function editSekolah($id)
    {
        $model = new SekolahModel();

        $data['sekolah'] = $model->find($id);

        $data['user'] = $this->adminData();

        return view('admin/edit_sekolah', $data);
    }

    // =========================
    // UPDATE SEKOLAH
    // =========================

    public function updateSekolah($id)
    {
        $model = new SekolahModel();

        $data = [

            'nama_sekolah' => $this->request->getPost('nama_sekolah'),

            'npsn' => $this->request->getPost('npsn'),

            'jenjang' => $this->request->getPost('jenjang'),

            'status' => $this->request->getPost('status'),

            'kecamatan' => $this->request->getPost('kecamatan'),

            'kelurahan' => $this->request->getPost('kelurahan'),

            'alamat' => $this->request->getPost('alamat'),

            'latitude' => $this->request->getPost('latitude'),

            'longitude' => $this->request->getPost('longitude'),

            'telepon' => $this->request->getPost('telepon'),

            'email' => $this->request->getPost('email'),

            'website' => $this->request->getPost('website'),

            'akreditasi' => $this->request->getPost('akreditasi')

        ];

        // FOTO SEKOLAH

        $foto = $this->request->getFile('foto');

        if($foto && $foto->isValid()){

            $namaFoto = $foto->getRandomName();

            $foto->move('uploads/sekolah/', $namaFoto);

            $data['foto'] = $namaFoto;

        }

        $model->update($id, $data);

        return redirect()->to('/admin/data-sekolah');
    }

    // =========================
    // HAPUS SEKOLAH
    // =========================

    public function hapusSekolah($id)
    {
        $model = new SekolahModel();

        $model->delete($id);

        return redirect()->to('/admin/data-sekolah');
    }

    // =========================
    // LAPORAN
    // =========================

    public function laporan()
    {
        $model = new SekolahModel();

        $tingkat = $this->request->getGet('tingkat');

        $kecamatan = $this->request->getGet('kecamatan');

        $builder = $model;

        if($tingkat != '' && $tingkat != null){

            $builder = $builder->where('jenjang', $tingkat);

        }

        if($kecamatan != '' && $kecamatan != null){

            $builder = $builder->where('kecamatan', $kecamatan);

        }

        $data['sekolah'] = $builder->findAll();

        $data['tingkat'] = $tingkat;

        $data['kecamatan'] = $kecamatan;

        $data['user'] = $this->adminData();

        return view('admin/laporan', $data);
    }

    // =========================
    // PENGATURAN
    // =========================

    public function pengaturan()
    {
        return view('admin/pengaturan', [
            'user' => $this->adminData()
        ]);
    }

    // =========================
    // UPDATE PROFILE
    // =========================

    public function updateProfile()
    {
        $db = \Config\Database::connect();

        $data = [

            'nama'  => $this->request->getPost('nama'),

            'email' => $this->request->getPost('email')

        ];

        // PASSWORD

        if($this->request->getPost('password') != ''){

            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );

        }

        // FOTO ADMIN

        $foto = $this->request->getFile('foto');

        if($foto && $foto->isValid()){

            $namaFoto = $foto->getRandomName();

            $foto->move('uploads/admin/', $namaFoto);

            $data['foto'] = $namaFoto;

        }

        $db->table('users')
           ->where('id', 1)
           ->update($data);

        return redirect()->to('/admin/pengaturan');
    }

}