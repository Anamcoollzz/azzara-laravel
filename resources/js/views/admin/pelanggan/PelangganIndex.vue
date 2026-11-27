<template>
	
<div class="main-panel">
			<div class="content">
				<div class="page-inner">
					<div class="page-header">
						<h4 class="page-title">Pelanggan</h4>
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
								<a href="#">Data</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Pelanggan</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="d-flex align-items-center">
										<h4 class="card-title">Data Pelanggan</h4>
									</div>
								</div>
								<div class="card-body">

									<div class="table-responsive">
										<table class="display table table-striped table-hover" >
											<thead>
												<tr>
													<th>No</th>
													<th>Nama Pelanggan</th>
													<th>Email</th>
													<th>Action</th>
												</tr>
											</thead>
											
											<tbody>
												<tr v-for="(pelanggan, index) in pelanggan" :key="pelanggan.id">
													<td>{{ index + 1 }}</td>
													<td>{{ pelanggan.name }}</td>
													<td>{{ pelanggan.email }}</td>
													<td>
														<div v-if="pelanggan.role === 'admin'">
															<button class="btn btn-xs btn-success">No Action</button>
														</div>
														<div v-else>
															<router-link :to="{name: 'PelangganEdit', params: { id: pelanggan.id }}" class="btn btn-xs btn-warning"><i class="fa fa-edit"></i></router-link>
                                            				<button class="btn btn-xs btn-danger" @click = "deletePost(pelanggan.id)"><i class="fa fa-trash"></i></button>
                                            			</div>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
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
      data() {
        return {
          pelanggan: []
        }
      },
      created() {
        let uri = 'api/pelanggan';
        this.axios.get(uri).then(response => {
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
        deletePost(id)
        {
            this.$swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Jika kamu hapus, maka data tidak akan kembali lagi.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Hapus Deh',
                cancelButtonText: 'Nggak Jadi'
                }).then((result) => {
                if (result.value) {
                    let uri = `api/pelanggan/delete/${id}`;
                    this.axios.delete(uri).then(response => {
                    	this.$swal.fire({
                        title: 'Success!',
                        text: 'Data Pelanggan Barhasil Dihapus!',
                        icon: 'success',
                        timer: 3000
                    });
                        this.pelanggan.splice(this.pelanggan.indexOf(id), 1);
                    });
                    console.log("Deleted barang with id ..." +id);
                }
            })
        },
    }
  };
</script>