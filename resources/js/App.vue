<template>
  <div id="app" class="wrapper">
    <Navigation />
    <router-view />
  </div>
</template>

<script>
import Navigation from "./skin/Navigation.vue";

export default {
  components: {
    Navigation
  }
};
</script>

<style>
.h-screen {
  height: 100vh;
}
</style>
