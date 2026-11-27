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
								<a href="#">Data</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Transaksi</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="d-flex align-items-center">
										<h4 class="card-title">Data Transaksi</h4>
										<router-link :to="{ name: 'TransaksiCreate' }" class="btn btn-primary btn-round ml-auto">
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
													<th>Nama Pelanggan</th>
													<th>Jumlah Beli</th>
													<th>Total</th>
												</tr>
											</thead>
											
											<tbody>
												<tr v-for="(transaksi, index) in transaksi" :key="transaksi.id">
													<td>{{ index + 1 }}</td>
													<td>{{ transaksi.nm_brg }}</td>
													<td>{{ transaksi.name }}</td>
													<td>{{ transaksi.jml_beli }} Unit</td>
													<td>Rp. {{ transaksi.jml_beli*transaksi.harga }}</td>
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
          transaksi: []
        }
      },
      created() {
        let uri = 'api/transaksi';
        this.axios.get(uri).then(response => {
            this.transaksi = response.data;
        }).catch(()=>{
        		this.$swal.fire({
                        title: 'Failed',
                        text: "Data Transaksi Tidak Tampil!",
                        icon: 'error',
                        timer: 3000
                    })
	        console.log("Error ...")
        });
    },
  };

</script>