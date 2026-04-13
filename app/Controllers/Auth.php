<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\AdminModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected $session;

    public function __construct()
    {
        $this->session = \Config\Services::session();
    }

    public function loginMahasiswaDosen()
    {
        if ($this->session->has('user_id')) {
            $userType = $this->session->get('user_type');
            if ($userType == 'dosen') {
                return redirect()->to('/dosen');
            } elseif ($userType == 'mahasiswa') {
                return redirect()->to('/mahasiswa');
            }
        }

        return view('dosen_mahasiswa_login');
    }

    public function loginAdmin()
    {
        if ($this->session->has('admin_id')) {
            return redirect()->to('/admin');
        }

        return view('admin_login');
    }

    // Proses login untuk dosen dan mahasiswa
    public function processLoginMahasiswaDosen()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $userType = $this->request->getPost('user_type');

        if ($userType == 'dosen') {
            $dosenModel = new DosenModel();
            $dosen = $dosenModel->validateLogin($username, $password);

            if ($dosen) {
                $this->session->set([
                    'user_id' => $dosen['dosen_id'],
                    'user_name' => $dosen['nama_lengkap'],
                    'user_type' => 'dosen',
                    'logged_in' => true
                ]);

                return redirect()->to('/dosen');
            } else {
                return redirect()->back()->with('error', 'Username atau password dosen tidak valid');
            }
        } elseif ($userType == 'mahasiswa') {
            $mahasiswaModel = new MahasiswaModel();
            $mahasiswa = $mahasiswaModel->validateLogin($username, $password);

            if ($mahasiswa) {
                $this->session->set([
                    'user_id' => $mahasiswa['mahasiswa_id'],
                    'user_name' => $mahasiswa['nama_lengkap'],
                    'user_type' => 'mahasiswa',
                    'logged_in' => true
                ]);

                return redirect()->to('/mahasiswa');
            } else {
                return redirect()->back()->with('error', 'Username atau password mahasiswa tidak valid');
            }
        } else {
            return redirect()->back()->with('error', 'Tipe pengguna tidak valid');
        }
    }

    // Proses login untuk admin
    public function processLoginAdmin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $adminModel = new AdminModel();
        $admin = $adminModel->validateLogin($username, $password);

        if ($admin) {
            $this->session->set([
                'admin_id' => $admin['admin_id'],
                'admin_name' => $admin['nama_lengkap'],
                'user_type' => 'admin',
                'logged_in' => true
            ]);

            return redirect()->to('/admin');
        } else {
            return redirect()->back()->with('error', 'Username atau password admin tidak valid');
        }
    }

    // Logout untuk semua jenis user
    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/login');
    }
}
