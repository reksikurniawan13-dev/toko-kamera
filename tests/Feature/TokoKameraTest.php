<?php

namespace Tests\Feature;

use App\Models\Camera;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokoKameraTest extends TestCase
{
    use RefreshDatabase;

    private function login(): void
    {
        $this->actingAs(User::factory()->create());
    }

    private function kamera(int $stok = 5, string $nama = 'EOS 90D'): Camera
    {
        return Camera::create([
            'nama' => $nama, 'merk' => 'Canon', 'jenis' => 'DSLR', 'harga' => 15000000, 'stok' => $stok,
        ]);
    }

    private function transaksi(Camera $kamera, array $ubah = []): array
    {
        return array_merge([
            'camera_id' => $kamera->id, 'tipe' => 'Jual', 'nama_pelanggan' => 'Budi',
            'jumlah' => 2, 'harga_satuan' => 15000000, 'tanggal' => '2026-12-17',
        ], $ubah);
    }

    public function test_halaman_data_wajib_login(): void
    {
        $this->get('/cameras')->assertRedirect('/');
        $this->get('/transactions')->assertRedirect('/');
    }

    public function test_login_benar_masuk_dan_login_salah_ditolak(): void
    {
        $user = User::factory()->create(); // password bawaan factory: "password"

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('login_error');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('cameras.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_crud_kamera(): void
    {
        $this->login();

        $this->post('/cameras', ['nama' => 'Alpha 7 IV', 'merk' => 'Sony', 'jenis' => 'Mirrorless', 'harga' => 30000000, 'stok' => 3])
            ->assertRedirect(route('cameras.index'));
        $kamera = Camera::firstOrFail();

        $this->get('/cameras')->assertOk()->assertSee('Alpha 7 IV')->assertSee('Rp 30.000.000');

        $this->put("/cameras/{$kamera->id}", ['nama' => 'Alpha 7 IV', 'merk' => 'Sony', 'jenis' => 'Mirrorless', 'harga' => 28000000, 'stok' => 4]);
        $this->assertSame(28000000, (int) $kamera->fresh()->harga);

        $this->delete("/cameras/{$kamera->id}");
        $this->assertNull($kamera->fresh());
    }

    public function test_jual_mengurangi_stok_dan_beli_menambah_stok(): void
    {
        $this->login();
        $kamera = $this->kamera(5);

        $this->post('/transactions', $this->transaksi($kamera, ['jumlah' => 2]))->assertSessionHasNoErrors();
        $this->assertSame(3, (int) $kamera->fresh()->stok);

        $this->post('/transactions', $this->transaksi($kamera, ['tipe' => 'Beli', 'jumlah' => 4]))->assertSessionHasNoErrors();
        $this->assertSame(7, (int) $kamera->fresh()->stok);
    }

    public function test_jual_melebihi_stok_ditolak(): void
    {
        $this->login();
        $kamera = $this->kamera(1);

        $this->post('/transactions', $this->transaksi($kamera, ['jumlah' => 2]))->assertSessionHasErrors('jumlah');
        $this->assertSame(1, (int) $kamera->fresh()->stok);
        $this->assertSame(0, Transaction::count());
    }

    public function test_edit_transaksi_pindah_kamera_memindahkan_stok(): void
    {
        $this->login();
        $a = $this->kamera(5, 'EOS 90D');
        $b = $this->kamera(1, 'EOS R50');

        $this->post('/transactions', $this->transaksi($a, ['jumlah' => 2]));
        $transaksi = Transaction::firstOrFail();

        $this->put("/transactions/{$transaksi->id}", $this->transaksi($b, ['jumlah' => 1]))->assertSessionHasNoErrors();
        $this->assertSame(5, (int) $a->fresh()->stok);
        $this->assertSame(0, (int) $b->fresh()->stok);
    }

    public function test_hapus_transaksi_mengembalikan_stok(): void
    {
        $this->login();
        $kamera = $this->kamera(5);

        $this->post('/transactions', $this->transaksi($kamera, ['jumlah' => 2]));
        $this->delete('/transactions/'.Transaction::firstOrFail()->id);

        $this->assertSame(5, (int) $kamera->fresh()->stok);
        $this->assertSame(0, Transaction::count());
    }

    public function test_hapus_pembelian_ditolak_jika_barangnya_sudah_terjual(): void
    {
        $this->login();
        $kamera = $this->kamera(0);

        $this->post('/transactions', $this->transaksi($kamera, ['tipe' => 'Beli', 'jumlah' => 3]));
        $beli = Transaction::firstOrFail();
        $this->post('/transactions', $this->transaksi($kamera, ['jumlah' => 3]));

        $this->delete("/transactions/{$beli->id}")->assertSessionHasErrors('jumlah');
        $this->assertSame(0, (int) $kamera->fresh()->stok);
        $this->assertNotNull($beli->fresh());
    }

    public function test_kamera_yang_punya_transaksi_tidak_bisa_dihapus(): void
    {
        $this->login();
        $kamera = $this->kamera(5);
        $this->post('/transactions', $this->transaksi($kamera));

        $this->delete("/cameras/{$kamera->id}")->assertSessionHasErrors('hapus');
        $this->assertNotNull($kamera->fresh());
    }

    public function test_nota_bisa_dibuka_untuk_dicetak(): void
    {
        $this->login();
        $kamera = $this->kamera(5);
        $this->post('/transactions', $this->transaksi($kamera, ['jumlah' => 2]));
        $transaksi = Transaction::firstOrFail();

        $this->get("/transactions/{$transaksi->id}/print")
            ->assertOk()
            ->assertSee('Nota Penjualan')
            ->assertSee('TRX-'.str_pad($transaksi->id, 4, '0', STR_PAD_LEFT))
            ->assertSee('Rp 30.000.000')
            ->assertSee('window.print()', false);
    }
}
