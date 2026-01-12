<?php
	include 'menu.php';
	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'http://localhost/setda/api.php/records/pegawai?order=nama',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
	));
	$response = curl_exec($curl);
	curl_close($curl);
	$data = json_decode($response);
?>

<button type="button" class="btn btn-success float-right" data-toggle="modal" data-target="#modalTambah">Tambah</button>
<h3>Pegawai</h3><br>

<table class="table table-bordered">
	<thead>
		<tr>
			<th>No.</th>
			<th>Nama</th>
			<th>NIP</th>
			<th>Tgl. Lahir</th>
			<th>Gol.</th>
			<th>Jabatan</th>
			<th>Aksi</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$no = 1;
			foreach ($data->records as $x) {
		?>
			<tr>
				<td class="text-center"><?= $no++ ?></td>
				<td><?= $x->nama ?></td>
				<td><?= $x->nip ?></td>
				<td><?= $x->tgl_lahir ?></td>
				<td><?= $x->gol ?></td>
				<td><?= $x->jabatan ?></td>
				<td class="text-center">
					<button type="button" class="btn btn-sm btn-info ubah" data-toggle="modal" data-target="#modalUbah"
						data-id="<?= $x->id_pegawai ?>"
						data-nama="<?= $x->nama ?>"
						data-nip="<?= $x->nip ?>"
						data-tgl_lahir="<?= $x->tgl_lahir ?>"
						data-gol="<?= $x->gol ?>"
						data-jabatan="<?= $x->jabatan ?>"
					>
						Ubah
					</button>
					<a href="pegawai-hapus.php?id=<?= $x->id_pegawai ?>" class="btn btn-sm btn-danger">
						Hapus
					</a>
				</td>
			</tr>
		<?php } ?>
	</tbody>
</table>

<div class="modal fade" id="modalTambah">
	<div class="modal-dialog">
		<form class="modal-content" method="POST" action="pegawai-tambah.php">
			<div class="modal-header">
				<h4 class="modal-title">Tambah Pegawai</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label>Nama</label>
					<input type="text" name="nama" class="form-control" required>
				</div>
				<div class="form-group">
					<label>NIP</label>
					<input type="text" name="nip" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Tanggal Lahir</label>
					<input type="date" name="tgl_lahir" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Golongan</label>
					<select name="gol" class="form-control" required>
						<option>I/a</option><option>I/b</option><option>I/c</option><option>I/d</option>
						<option>II/a</option><option>II/b</option><option>II/c</option><option>II/d</option>
						<option>III/a</option><option>III/b</option><option>III/c</option><option>III/d</option>
						<option>IV/a</option><option>IV/b</option><option>IV/c</option><option>IV/d</option>
						<option>IV/e</option>
					</select>
				</div>
				<div class="form-group">
					<label>Jabatan</label>
					<input type="text" name="jabatan" class="form-control" required>
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-primary">Simpan</button>
			</div>
		</form>
	</div>
</div>

<div class="modal fade" id="modalUbah">
	<div class="modal-dialog">
		<form class="modal-content" method="POST" action="pegawai-ubah.php">
			<div class="modal-header">
				<h4 class="modal-title">Ubah Pegawai</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<input type="hidden" name="id" id="id">
				<div class="form-group">
					<label>Nama</label>
					<input type="text" name="nama" class="form-control" id="nama" required>
				</div>
				<div class="form-group">
					<label>NIP</label>
					<input type="text" name="nip" class="form-control" id="nip" required>
				</div>
				<div class="form-group">
					<label>Tanggal Lahir</label>
					<input type="date" name="tgl_lahir" class="form-control" id="tgl_lahir" required>
				</div>
				<div class="form-group">
					<label>Golongan</label>
					<select name="gol" class="form-control" id="gol" required>
						<option>I/a</option><option>I/b</option><option>I/c</option><option>I/d</option>
						<option>II/a</option><option>II/b</option><option>II/c</option><option>II/d</option>
						<option>III/a</option><option>III/b</option><option>III/c</option><option>III/d</option>
						<option>IV/a</option><option>IV/b</option><option>IV/c</option><option>IV/d</option>
						<option>IV/e</option>
					</select>
				</div>
				<div class="form-group">
					<label>Jabatan</label>
					<input type="text" name="jabatan" class="form-control" id="jabatan" required>
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-success">Simpan</button>
			</div>
		</form>
	</div>
</div>

<script>
	$(document).on('click', '.ubah', function () {
		$('#id').val($(this).data('id'))
		$('#nama').val($(this).data('nama'))
		$('#nip').val($(this).data('nip'))
		$('#tgl_lahir').val($(this).data('tgl_lahir'))
		$('#gol').val($(this).data('gol'))
		$('#jabatan').val($(this).data('jabatan'))
	})
</script>

</div>
</body>
</html>