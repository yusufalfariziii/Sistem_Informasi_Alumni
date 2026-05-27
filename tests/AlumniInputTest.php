<?php

require_once 'D:\MPPL\Sistem_Informasi_Alumni-main\project\src\AlumniService.php';

use PHPUnit\Framework\TestCase;

class AlumniInputTest extends TestCase
{
    private $mockConn;
    private $alumniService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockConn = $this->createMock(mysqli::class);
        $this->alumniService = new AlumniService($this->mockConn);
    }

    public function testValidateValidData(): void
    {
        $validData = [
            'nim' => '202012345',
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_hp' => '081234567890',
            'tahun_lulus' => 2024,
            'program_studi' => 'Teknik Informatika',
            'pekerjaan' => 'Programmer',
            'linkedin' => '',
            'ig' => '',
            'fb' => '',
            'tiktok' => '',
            'tempat_bekerja' => '',
            'alamat_bekerja' => '',
            'posisi' => '',
            'jenis_pekerjaan' => null,
            'sosmed_tempat_kerja' => ''
        ];

        $errors = $this->alumniService->validateAlumniData($validData);
        $this->assertEmpty($errors);
    }

    public function testValidateEmptyNim(): void
    {
        $data = ['nim' => '', 'nama' => 'Budi'];
        $errors = $this->alumniService->validateAlumniData($data);
        $this->assertArrayHasKey('nim', $errors);
        $this->assertEquals('NIM wajib diisi', $errors['nim']);
    }

    public function testValidateNimTooShort(): void
    {
        $data = ['nim' => '123', 'nama' => 'Budi'];
        $errors = $this->alumniService->validateAlumniData($data);
        $this->assertArrayHasKey('nim', $errors);
        $this->assertEquals('NIM minimal 8 digit angka', $errors['nim']);
    }

    public function testValidateEmptyNama(): void
    {
        $data = ['nim' => '202012345', 'nama' => ''];
        $errors = $this->alumniService->validateAlumniData($data);
        $this->assertArrayHasKey('nama', $errors);
        $this->assertEquals('Nama wajib diisi', $errors['nama']);
    }

    public function testValidateInvalidEmail(): void
    {
        $data = [
            'nim' => '202012345',
            'nama' => 'Budi',
            'email' => 'budi-invalid-email'
        ];
        $errors = $this->alumniService->validateAlumniData($data);
        $this->assertArrayHasKey('email', $errors);
        $this->assertEquals('Format email tidak valid', $errors['email']);
    }

    public function testValidateInvalidPhoneNumber(): void
    {
        $data = [
            'nim' => '202012345',
            'nama' => 'Budi',
            'no_hp' => '123'
        ];
        $errors = $this->alumniService->validateAlumniData($data);
        $this->assertArrayHasKey('no_hp', $errors);
    }

    public function testSaveAlumniValidationFails(): void
    {
        $invalidData = [
            'nim' => '123',
            'nama' => '',
            'email' => 'invalid-email'
        ];

        $result = $this->alumniService->saveAlumni($invalidData);
        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('nim', $result['errors']);
        $this->assertArrayHasKey('nama', $result['errors']);
    }
}