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
								<a href="#">Pelanggan</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Edit Pelanggan</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Edit Pelanggan</div>
								</div>
								
								<div class="card-body">
									<form method="POST" @submit.prevent="updatePelanggan" enctype="multipart/form-data">
									<div class="form-group">
										<label for="name">Nama Pelanggan</label>
										<input type="text" v-model="pelanggan.name" class="form-control" id="name" placeholder="Enter Nama Pelanggan" required>
									</div>
									
									<div class="form-group">
										<label for="nohp">No Handphone</label>
										<input type="number" v-model="pelanggan.nohp" class="form-control" id="nohp" placeholder="Enter No Handphone" required>
									</div>
									
									<div class="form-group">
										<label for="alamat">Alamat</label>
										<textarea v-model="pelanggan.alamat" class="form-control enter" id="alamat" placeholder="Enter Alamat" rows="5" required></textarea>
									</div>
									<div class="form-group">
										<label for="foto">Foto</label>
										<input type="file" class="form-control" @change="handleOnchange" id="foto" required>
									</div>
									
									<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Ubah</button>
									<router-link :to="{ name: 'PelangganIndex' }" class="btn btn-danger"><i class="fa fa-undo"></i> Cancel</router-link>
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
                pelanggan:{},
                errors: [],
                name: null,
                nohp: null,
                alamat: null,
                foto: null,
            }
        },
        created() {
        let uri = `/api/pelanggan/edit/${this.$route.params.id}`;
        this.axios.get(uri).then((response) => {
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
    },
        methods: {
        	handleOnchange(e) {
            	let file = e.target.files[0];
            	let reader = new FileReader();

            	if(file['size'] < 5111775) {
            		reader.onloadend = (file) => {
            			this.pelanggan.foto = reader.result;
            		}
            		reader.readAsDataURL(file);
            	}else {
            		alert('File size can not be bigger than 5 MB');
            	}
            },
            updatePelanggan(e){
                if (this.$data.pelanggan.name != null && this.$data.pelanggan.nohp != null
                	&& this.$data.pelanggan.alamat != null && this.$data.pelanggan.foto != null) {
                    
                    let uri = `/api/pelanggan/update/${this.$route.params.id}`;
                    this.axios.put(uri, this.pelanggan).then((response) => {
                        this.$swal.fire({
                        title: 'Success',
                        text: "Data Pelanggan Berhasil Diubah!",
                        icon: 'success',
                        timer: 3000
                    })
                        this.$router.push({name: 'PelangganIndex'})
                    }).catch(()=>{
                        this.$swal.fire({
                        title: 'Failed',
                        text: "Data Pelanggan Gagal Diubah!",
                        icon: 'error',
                        timer: 3000
                    })
                        console.log("Error ...")
                    });
                    return true;
                }
 
                this.errors = [];
 
                if (!this.name) {
                    this.errors.push('Nama pelanggan wajib diisi !');
                }
                if (!this.nohp) {
                    this.errors.push('No Handphone wajib diisi !');
                }
                if (!this.alamat) {
                    this.errors.push('Alamat wajib diisi !');
                }
                if (!this.foto) {
                    this.errors.push('Foto wajib diisi !');
                }
 
                e.preventDefault();
            }
        }
    };
</script>