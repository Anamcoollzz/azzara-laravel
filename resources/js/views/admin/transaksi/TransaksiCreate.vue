<style type="text/css">
    .enter{
        white-space: pre-line;
    }
</style>

<template>

	<div class="main-panel">
			<div class="content">
				<div class="page-inner">
					<div class="page-header">
						<h4 class="page-title">Transaksi</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="#">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Create</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Transaksi Create</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Transaksi Create</div>
								</div>
								
								<div class="card-body">
									<form method="POST" @submit.prevent="transaksiCreate" enctype="multipart/form-data">
									<div class="form-group">
										<label for="id_brg">Nama Barang</label>
										<select v-model="transaksi.id_brg" id="id_brg" class="form-control" required>
											<option v-for="(barang) in barang" v-bind:value="barang.id">{{ barang.nm_brg }}</option>
										</select>
									</div>
									<div class="form-group">
										<label for="id_pelanggan">Nama Pelanggan</label>
										<select v-model="transaksi.id_pelanggan" id="id_pelanggan" class="form-control" required>
											<option v-for="(pelanggan) in pelanggan" v-bind:value="pelanggan.id">{{ pelanggan.name }}</option>
										</select>
									</div>
									<div class="form-group">
										<label for="jml_beli">Jumlah Beli</label>
										<input type="number" v-model="transaksi.jml_beli" class="form-control" id="jml_beli" placeholder="Enter Jumlah Beli" required>
									</div>
									
									<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
									<router-link :to="{ name: 'TransaksiIndex' }" class="btn btn-danger"><i class="fa fa-undo"></i> Cancel</router-link>
								</form>
								
							</div>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		</div>
                         
</template>

<script>
    export default {
        data(){
            return {
                barang: {},
                pelanggan: {},
                transaksi: {},
                errors: [],
                id_brg: null,
                id_pelanggan: null,
                jml_beli: null,
            }
        },
    	created() {
	        let uriPelanggan = `/api/pelanggan`;
	        this.axios.get(uriPelanggan).then((response) => {
	            this.pelanggan = response.data;
	        }).catch(()=>{
	        	this.$swal.fire({
                        title: 'Failed',
                        text: "Data Pelanggan Tidak Tampil!",
                        icon: 'error',
                        timer: 3000
                    })
	        	console.log("Error ...")
	        });
	        let uriBarang = `/api/barang`;
	        this.axios.get(uriBarang).then((response) => {
	            this.barang = response.data;
	        }).catch(()=>{
	        	this.$swal.fire({
                        title: 'Failed',
                        text: "Data Barang Tidak Tampil!",
                        icon: 'error',
                        timer: 3000
                    })
	        	console.log("Error ...")
	        });
    	},
		
        methods: {
            transaksiCreate(e){
                if (this.$data.transaksi.id_brg != null && this.$data.transaksi.id_pelanggan != null
                	&& this.$data.transaksi.jml_beli != null) {
                    
                    let uri = `/api/transaksi/store`;
                    this.axios.post(uri, this.transaksi).then((response) => {
                    	this.$swal.fire({
                        title: 'Success',
                        text: "Data Transaksi Berhasil Disimpan!",
                        icon: 'success',
                        timer: 3000
                    })
                        this.$router.push({name: 'TransaksiIndex'});
                    }).catch(()=>{
                    	this.$swal.fire({
                        title: 'Failed',
                        text: "Data Transaksi Gagal Disimpan!",
                        icon: 'error',
                        timer: 3000
                    })
                    	console.log("Error ...")
                    });
                    return true;
                }
 
                this.errors = [];
 
                if (!this.id_brg) {
                    this.errors.push('Nama barang wajib diisi !');
                }
                if (!this.id_pelanggan) {
                    this.errors.push('Nama Pelanggan wajib diisi !');
                }
                if (!this.jml_beli) {
                    this.errors.push('Jumlah Beli wajib diisi !');
                }
 
                e.preventDefault();
            }
        }
    };
</script>