<?php

class AlumniService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function validateAlumniData($data): array {
        $errors = [];

        if (empty($data['nim'])) {
            $errors['nim'] = 'NIM wajib diisi';
        } elseif (!preg_match('/^\d{8,}$/', $data['nim'])) {
            $errors['nim'] = 'NIM minimal 8 digit angka';
        }

        if (empty($data['nama'])) {
            $errors['nama'] = 'Nama wajib diisi';
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid';
        }

        if (!empty($data['no_hp']) && !preg_match('/^(\+62|62|0)[0-9]{9,12}$/', $data['no_hp'])) {
            $errors['no_hp'] = 'Nomor HP tidak valid (minimal 10 digit, maksimal 13 digit)';
        }

        if (!empty($data['tahun_lulus']) && ($data['tahun_lulus'] < 1990 || $data['tahun_lulus'] > date('Y'))) {
            $errors['tahun_lulus'] = 'Tahun lulus tidak valid';
        }

        return $errors;
    }

    public function saveAlumni($data): array {
        $errors = $this->validateAlumniData($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $stmt = $this->conn->prepare("INSERT INTO alumni (nim, nama, tahun_lulus, program_studi, pekerjaan, linkedin, ig, fb, tiktok, email, no_hp, tempat_bekerja, alamat_bekerja, posisi, jenis_pekerjaan, sosmed_tempat_kerja) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            return ['success' => false, 'errors' => ['database' => 'Prepare statement gagal: ' . $this->conn->error]];
        }

        $stmt->bind_param(
            "ssisssssssssssss",
            $data['nim'],
            $data['nama'],
            $data['tahun_lulus'],
            $data['program_studi'],
            $data['pekerjaan'],
            $data['linkedin'],
            $data['ig'],
            $data['fb'],
            $data['tiktok'],
            $data['email'],
            $data['no_hp'],
            $data['tempat_bekerja'],
            $data['alamat_bekerja'],
            $data['posisi'],
            $data['jenis_pekerjaan'],
            $data['sosmed_tempat_kerja']
        );

        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Data alumni berhasil disimpan'];
        } else {
            $error = $stmt->error;
            $stmt->close();

            if (strpos($error, 'Duplicate entry') !== false) {
                return ['success' => false, 'errors' => ['nim' => 'NIM sudah terdaftar dalam sistem']];
            }
            return ['success' => false, 'errors' => ['database' => 'Error: ' . $error]];
        }
    }
}