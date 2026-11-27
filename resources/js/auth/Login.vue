<template>
<div class="login">
  <div class="wrapper wrapper-login">
    <div class="container container-login animated fadeIn">
      <h3 class="text-center">Silahkan Login</h3>
      <div class="login-form">
        <form method="POST" @submit.prevent="Login">
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" v-model="user.email" placeholder="Email ..." class="form-control" id="email" required>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input id="password" v-model="user.password" type="password" class="form-control" placeholder="Password ..." required>
        </div>
        
        <div class="form-action mb-3">
          <button type="submit" class="btn btn-primary btn-rounded btn-login">Login</button>
        </div>
        </form>

        <div class="login-account">
          <span class="msg">Belum Punya Akun ?</span>
          <router-link :to="{ name: 'Register' }" class="link">Silahkan Register</router-link>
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
              user:{},
              errors: [],
              email: null,
              password: null,
            }
        },

  methods: {
    Login(e) {
      if (this.$data.user.email != null && this.$data.user.password != null) {
                    let uri = '/api/login';
                    this.axios.post(uri, this.user).then((response) => {
                      this.$root.$emit("login", true);
                      localStorage.setItem("auth", "true");
                      this.$swal.fire({
                        title: 'Success',
                        text: "Login Successfully",
                        icon: 'success',
                        timer: 3000
                    })
                        this.$router.push({name: 'Dashboard'});
                    }).catch(()=>{
                      this.$swal.fire({
                        title: 'Failed',
                        text: "Login Failed",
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
 
                e.preventDefault();
            }
        }
  };
</script>