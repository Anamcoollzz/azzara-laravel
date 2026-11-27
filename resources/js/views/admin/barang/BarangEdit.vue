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
						<h4 class="page-title">Edit</h4>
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
								<a href="#">Barang</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Edit Barang</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Edit Barang</div>
								</div>
								
								<div class="card-body">
									<form method="POST" @submit.prevent="updateBarang" enctype="multipart/form-data">
									<div class="form-group">
										<label for="nm_brg">Nama Barang</label>
										<input type="text" v-model="barang.nm_brg" class="form-control" id="nm_brg" placeholder="Enter Nama Barang" required>
									</div>
									<div class="form-group">
										<label for="jns_brg">Jenis Barang</label>
										<select v-model="barang.jns_brg" id="jns_brg" class="form-control" required>
											<option>Elektronik</option>
											<option>Makanan</option>
											<option>Kecantikan</option>
										</select>
									</div>
									<div class="form-group">
										<label for="harga">Harga</label>
										<input type="number" v-model="barang.harga" class="form-control" id="harga" placeholder="Enter Harga" required>
									</div>
									<div class="form-group">
										<label for="stok">Stok</label>
										<input type="number" v-model="barang.stok" class="form-control" id="stok" placeholder="Enter Stok" required>
									</div>
									<div class="form-group">
										<label for="deskripsi">Deskripsi</label>
										<textarea v-model="barang.deskripsi" class="form-control enter" id="deskripsi" placeholder="Enter Deskripsi" rows="5" required></textarea>
									</div>
									<div class="form-group">
										<label for="foto">Foto</label>
										<input type="file" class="form-control" @change="handleOnchange" id="foto" required>
									</div>
									
									<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Ubah</button>
									<router-link :to="{ name: 'BarangIndex' }" class="btn btn-danger"><i class="fa fa-undo"></i> Cancel</router-link>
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
                barang:{},
                errors: [],
                nm_brg: null,
                jns_brg: null,
                harga: null,
                stok: null,
                deskripsi: null,
                foto: null,
            }
        },
        created() {
        let uri = `/api/barang/edit/${this.$route.params.id}`;
        this.axios.get(uri).then((response) => {
            this.barang = response.data;
        }).catch(()=>{
                this.$swal.fire({
                        title: 'Failed',
                        text: "Data Barang Tidak Tampil!",
                        icon: 'error',
                        timer: 3000
                    })
                console.log("Error ...")
            });;
    },
        methods: {
        	handleOnchange(e) {
            	let file = e.target.files[0];
            	let reader = new FileReader();

            	if(file['size'] < 5111775) {
            		reader.onloadend = (file) => {
            			this.barang.foto = reader.result;
            		}
            		reader.readAsDataURL(file);
            	}else {
            		alert('File size can not be bigger than 5 MB');
            	}
            },
            updateBarang(e){
                if (this.$data.barang.nm_brg != null && this.$data.barang.jns_brg != null
                	&& this.$data.barang.harga != null && this.$data.barang.stok != null
                	&& this.$data.barang.deskripsi != null) {
                	
                    let uri = `/api/barang/update/${this.$route.params.id}`;
                    this.axios.put(uri, this.barang).then((response) => {
                    	this.$swal.fire({
                        title: 'Success',
                        text: "Data Barang Berhasil Diubah!",
                        icon: 'success',
                        timer: 3000
                    })
                        this.$router.push({name: 'BarangIndex'});
                    }).catch(()=>{
                    	this.$swal.fire({
                        title: 'Failed',
                        text: "Data Barang Gagal Diubah!",
                        icon: 'success',
                        timer: 3000
                    })
                    	console.log("Error ...")
                    });
                    return true;
                }
 
                this.errors = [];
 
                if (!this.nm_brg) {
                    this.errors.push('Nama barang wajib diisi !');
                }
                if (!this.jns_brg) {
                    this.errors.push('Jenis barang wajib diisi !');
                }
                if (!this.harga) {
                    this.errors.push('Harga wajib diisi !');
                }
                if (!this.stok) {
                    this.errors.push('Stok wajib diisi !');
                }
                if (!this.deskripsi) {
                    this.errors.push('Deskripsi wajib diisi !');
                }
                if (!this.foto) {
                    this.errors.push('Foto wajib diisi !');
                }
 
                e.preventDefault();
            }
        }
    };
</script>