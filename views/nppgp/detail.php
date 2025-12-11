<div style="padding: 15px 50px;">
	<table class="table table-striped table-bordered table-hover datatable dataTable" border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td width="200px"><strong>Nama yang di Nilai </strong></td>
			<td><?php echo $pegawai->nama; ?></td>
		</tr>
		<tr>
			<td><strong>Jabatan</strong></td>
			<td><?php echo $pegawai->nama_jabatan; ?></td>
		</tr>
		<tr>
			<td><strong>Unit Kerja</strong></td>
			<td><?php echo $pegawai->nama_unit_kerja; ?></td>
		</tr>
	</table>
	<br />
	
	<!-- Menampilkan form isian -->
	<?php 
	$hidden_form = array('id' => $nppgp_id, 'nppgp_id' => $nppgp_id);
	echo form_open_multipart($form_action, array('id' => 'finput_acc_penilaian_kinerja', 'class' => 'form-horizontal detail'), $hidden_form);
	?>

		<div>
			<br />
			<strong>HASIL PENILAIAN KINERJA</strong>
			<table class="table table-striped table-bordered table-hover datatable dataTable" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="200px">Predikat</td>
					<td><strong><?php echo $nppgp->nilai_grade . '(' . $nppgp->status_grade . ')'; ?></strong></td>
				</tr>
				<tr>
					<td>Imbalan kerja</td>
					<td><strong><?php echo $nppgp->nilai_ik; ?> KN</strong></td>
				</tr>
			</table>

			<br />
			<strong>PENETAPAN JABATAN</strong>
			<table class="table table-striped table-bordered table-hover datatable dataTable" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="200px">Jabatan Lama</td>
					<td><?php echo $nppgp->nama_jabatan_lama; ?></td>
				</tr>
				<tr>
					<td>Jabatan Baru</td>
					<td><?php echo $nppgp->nama_jabatan_baru; ?></td>
				</tr>			
			</table>

			<br />
			<strong>PENETAPAN PANGKAT</strong>
			<table class="table table-striped table-bordered table-hover datatable dataTable" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="200px">Pangkat Lama</td>
					<td><?php echo $nppgp->pangkat_lama; ?></td>
				</tr>
				<tr>
					<td>Pangkat Baru</td>
					<td><?php echo $nppgp->pangkat_baru; ?></td>
				</tr>
				<tr>
					<td>Terhitung mulai tanggal</td>
					<td><?php echo hgenerator::switch_tanggal($nppgp->pangkat_terhitung_mulai, 1); ?></td>
				</tr>
				<tr>
					<td>Kenaikan berikutnya</td>
					<td><?php echo hgenerator::switch_tanggal($nppgp->pangkat_kenaikan_berikutnya, 1); ?></td>
				</tr>
				<tr>
					<td>Pangkat maksimal pada jabatan baru</td>
					<td></td>
				</tr>			
			</table>

			<br />
			<strong>PENETAPAN GAJI DAN TUNJANGAN</strong>
			<table class="table table-striped table-bordered table-hover datatable dataTable" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="200px">Imbalan kerja</td>
					<td><?php echo $nppgp->nilai_imbalan_kerja != '' ? 'Rp. ' . number_format($nppgp->nilai_imbalan_kerja, 2) : '0'; ?></td>
				</tr>
				<tr>
					<td>Tunjangan Kesejahteraan</td>
					<td><?php echo $nppgp->nilai_tunjangan_kesejahteraan != '' ? 'Rp. ' . number_format($nppgp->nilai_tunjangan_kesejahteraan, 2) : '0'; ?></td>
				</tr>
				<tr>
					<td>Tunjangan Jabatan</td>
					<td><?php echo $nppgp->nilai_tunjangan_jabatan != '' ? 'Rp. ' . number_format($nppgp->nilai_tunjangan_jabatan, 2) : '0'; ?></td>
				</tr>
				<tr>
					<td>Terhitung mulai tanggal</td>
					<td><?php echo hgenerator::switch_tanggal($nppgp->tunjangan_terhitung_mulai, 1); ?></td>
				</tr>
				<tr>
					<td>Kenaikan berikutnya</td>
					<td><?php echo hgenerator::switch_tanggal($nppgp->tunjangan_kenaikan_berikutnya, 1); ?></td>
				</tr>
				<tr>
					<td>Status Approval</td>
					<td>
						<input type="radio" name="approval" value="1"> Setuju
						<input type="radio" name="approval" value="0"> TidakSetuju
					</td>
				</tr>
				<tr>
					<td>Keterangan</td>
					<td><textarea name="keterangan" cols="50" rows="3"></textarea></td>
				</tr>
				<tr>
                    <td></td>
                    <td>
                        <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save-penilaian-kinerja', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput_acc_penilaian_kinerja', '#button-back')")); ?>
                    </td>
                </tr>	
			</table>
		</div>

	<?php echo form_close(); ?>

</div>

<script type="text/javascript">
	$(function() {
		$('.chosen').chosen();
	});
</script>