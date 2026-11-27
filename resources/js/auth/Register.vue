<template>
<div class="login">
  <div class="wrapper wrapper-login">
    <div class="container container-login animated fadeIn">
      <h3 class="text-center">Silahkan Daftar</h3>
      <div class="login-form">
        <form method="POST" @submit.prevent="Register">
        <div class="form-group">
          <label for="name">Nama Lengkap</label>
          <input type="text" v-model="user.name" placeholder="Nama Lengkap ..." class="form-control" id="name" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" v-model="user.email" placeholder="Email ..." class="form-control" id="email" required>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input id="password" v-model="user.password" type="password" class="form-control" placeholder="Password ..." required>
        </div>
        <div class="form-group">
          <label for="password_confirmation">Password Confirm</label>
          <input id="password_confirmation" v-model="user.password_confirmation" type="password" class="form-control" placeholder="Password Confirm ..." required>
        </div>
        
        <div class="form-action mb-3">
          <button type="submit" class="btn btn-primary btn-rounded btn-login">Register</button>
        </div>
        </form>

        <div class="login-account">
          <span class="msg">Sudah Punya Akun ?</span>
          <router-link :to="{ name: 'Login' }" class="link">Silahkan Login</router-link>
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
                user:{},
                errors: [],
                name: null,
                email: null,
                password:null,
                password_confirmation:null,
            }
        },
        methods: {
            Register(e){
                 
                if (this.$data.user.email != null && this.$data.user.password != null && 
                    this.$data.user.name != null && this.$data.user.password_confirmation != null) {
                    
                    let uri = '/api/register';
                    this.axios.post(uri, this.user).then((response) => {
                        this.$swal.fire({
                        title: 'Success',
                        text: "Register Successfully",
                        icon: 'success',
                        timer: 3000
                    })
                        this.$router.push({name: 'Login'});
                    }).catch(()=>{
                      this.$swal.fire({
                        title: 'Failed',
                        text: "Register Failed",
                        icon: 'error',
                        timer: 3000
                    })
                      console.log("Error ....")
                    });
                    return true;
                }
 
                this.errors = [];
 
                if (!this.email) {
                    this.errors.push('Email wajib diisi !');
                }
                if (!this.password) {
                    this.errors.push('Password wajib diisi !');
                }
                if (!this.name) {
                    this.errors.push('Name wajib diisi !');
                }
                if (!this.password_confirmation) {
                    this.errors.push('Password Confirm wajib diisi !');
                }
 
                e.preventDefault();
            }
        }
    };
</script>