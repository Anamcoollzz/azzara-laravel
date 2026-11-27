<template>
	
<div class="main-panel">
			<div class="content">
				<div class="page-inner">
					<div class="page-header">
						<h4 class="page-title">Barang</h4>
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
								<a href="#">Barang</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="d-flex align-items-center">
										<h4 class="card-title">Data Barang</h4>
										<router-link :to="{ name: 'BarangCreate' }" class="btn btn-primary btn-round ml-auto">
											<i class="fa fa-plus"></i>
											Create
										</router-link>
									</div>
								</div>
								<div class="card-body">

									<div class="table-responsive">
										<table class="display table table-striped table-hover" >
											<thead>
												<tr>
													<th>No</th>
													<th>Nama Barang</th>
													<th>Jenis Barang</th>
													<th>Harga</th>
													<th>Stok</th>
													<th>Action</th>
												</tr>
											</thead>
											
											<tbody>
												<tr v-for="(barang, index) in barang" :key="barang.id">
													<td>{{ index + 1 }}</td>
													<td>{{ barang.nm_brg }}</td>
													<td>{{ barang.jns_brg }}</td>
													<td>Rp. {{ barang.harga }}</td>
													<td>{{ barang.stok }} Unit</td>
													<td>
														<router-link :to="{name: 'BarangEdit', params: { id: barang.id }}" class="btn btn-xs btn-warning"><i class="fa fa-edit"></i></router-link>
                                            			<button class="btn btn-xs btn-danger" @click = "deletePost(barang.id)"><i class="fa fa-trash"></i></button>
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
          barang: []
        }
      },
      created() {
        let uri = 'api/barang';
        this.axios.get(uri).then(response => {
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
                    let uri = `api/barang/delete/${id}`;
                    this.axios.delete(uri).then(response => {
                    	this.$swal.fire({
                        title: 'Success!',
                        text: 'Data Barang Barhasil Dihapus!',
                        icon: 'success',
                        timer: 3000
                    });
                        this.barang.splice(this.barang.indexOf(id), 1);
                    });
                    console.log("Deleted barang with id ..." +id);
                }
            })
        },
    }
  };
</script>