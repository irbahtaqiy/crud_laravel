<template>
  <div class="page">
    <div class="bg-balls" aria-hidden="true">
      <span class="bg-ball ball-1" />
      <span class="bg-ball ball-2" />
      <span class="bg-ball ball-3" />
      <span class="bg-ball ball-4" />
      <span class="bg-ball ball-5" />
    </div>
    <div class="deco-dot" />

    <div class="card" :class="{ 'card-leaving': pageTransition }">
      <div class="hero">
        <div class="blob blob-mustard" />
        <div class="blob blob-plum" />
        <div class="blob blob-coral" />
        <div class="hero-title">Uniqlo<br />TaqiyCurut</div>
      </div>

      <form @submit.prevent="handleLogin" class="form-area">
        <div class="field">
          <input
            v-model="form.email"
            type="email"
            placeholder=" "
            autocomplete="username"
            required
          />
          <label>Email</label>
          <span class="underline-fill" />
        </div>

        <div class="field">
          <input
            v-model="form.password"
            :type="showPassword ? 'text' : 'password'"
            placeholder=" "
            autocomplete="current-password"
            required
          />
          <label>Password</label>
          <button
            type="button"
            class="toggle-eye"
            :class="{ active: showPassword }"
            @click="showPassword = !showPassword"
            aria-label="Tampilkan password"
          >
            <svg
              width="18"
              height="18"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </button>
          <span class="underline-fill" />
        </div>

        <div class="signin-row">
          <span class="signin-label">Masuk</span>
          <button
            type="submit"
            class="signin-btn"
            :class="{ loading }"
            :disabled="loading"
            aria-label="Masuk"
          >
            <svg
              class="arrow-icon"
              width="20"
              height="20"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
            <span class="spinner" />
          </button>
        </div>
      </form>

      <Transition
        enter-active-class="toast-enter"
        leave-active-class="toast-leave"
      >
        <div v-if="errorMsg" class="toast">{{ errorMsg }}</div>
      </Transition>
    </div>

    <div v-if="pageTransition" class="cover-transition" aria-hidden="true">
      <span class="cover-blob cover-blob-1" />
      <span class="cover-blob cover-blob-2" />
      <span class="cover-blob cover-blob-3" @animationend="onCoverDone" />
    </div>
  </div>
</template>

<script setup>
const form = ref({ email: "", password: "" });
const loading = ref(false);
const errorMsg = ref("");
const showPassword = ref(false);
const pageTransition = ref(false);

// Penampung Promise API
const loginPromise = ref(null);

const handleLogin = () => {
  loading.value = true;
  errorMsg.value = "";

  // 1. Langsung pemicu animasi transisi bola-bola
  pageTransition.value = true;

  // 2. Jalankan API bersamaan di background
  loginPromise.value = $fetch(
    "http://localhost/crud-laravel/public/api/login",
    {
      method: "POST",
      body: form.value,
    },
  );
};

const onCoverDone = async () => {
  try {
    // Tunggu hasil API jika animasi selesai lebih dulu
    await loginPromise.value;

    useCookie("token").value = "admin";

    // Langsung pindah ke kasir tanpa delay
    navigateTo("/kasir");
  } catch (err) {
    // Jika gagal, batalkan transisi bola dan tampilkan pesan error
    pageTransition.value = false;
    loading.value = false;
    errorMsg.value = "Email atau password salah.";
  }
};
</script>

<style>
@import url("https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Nunito+Sans:wght@400;600;700&display=swap");

.page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: radial-gradient(
    circle at top left,
    #f4efe9 0%,
    #ece5da 42%,
    #e3d8ca 100%
  );
  font-family: "Nunito Sans", sans-serif;
  position: relative;
  overflow: hidden;
}

.page::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: repeating-linear-gradient(
    -35deg,
    transparent 0px,
    transparent 90px,
    rgba(43, 33, 38, 0.05) 90px,
    rgba(43, 33, 38, 0.05) 91px
  );
  pointer-events: none;
}

.bg-balls {
  position: absolute;
  inset: 0;
  overflow: hidden;
  pointer-events: none;
}

.bg-ball {
  position: absolute;
  display: block;
  border-radius: 50%;
  filter: blur(1px);
  opacity: 0.72;
  animation: drift 18s ease-in-out infinite alternate;
}

.ball-1 {
  width: 120px;
  height: 120px;
  left: 9%;
  top: 12%;
  background: rgba(255, 141, 125, 0.32);
  animation-delay: -2s;
}

.ball-2 {
  width: 180px;
  height: 180px;
  right: 12%;
  top: 14%;
  background: rgba(85, 40, 74, 0.18);
  animation-duration: 21s;
}

.ball-3 {
  width: 150px;
  height: 150px;
  left: 18%;
  bottom: 10%;
  background: rgba(225, 210, 106, 0.26);
  animation-duration: 16s;
}

.ball-4 {
  width: 200px;
  height: 200px;
  right: 18%;
  bottom: 12%;
  background: rgba(255, 255, 255, 0.38);
  animation-duration: 24s;
}

.ball-5 {
  width: 90px;
  height: 90px;
  left: 52%;
  top: 16%;
  background: rgba(85, 40, 74, 0.12);
  animation-duration: 13s;
}

@keyframes drift {
  0% {
    transform: translate3d(0, 0, 0) scale(1);
  }
  25% {
    transform: translate3d(32px, -18px, 0) scale(1.08);
  }
  50% {
    transform: translate3d(80px, 26px, 0) scale(0.96);
  }
  75% {
    transform: translate3d(-26px, 54px, 0) scale(1.12);
  }
  100% {
    transform: translate3d(60px, -12px, 0) scale(0.98);
  }
}

.deco-dot {
  position: absolute;
  top: 46%;
  right: 8%;
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: #f4f0e9;
  box-shadow: 0 6px 16px rgba(43, 33, 38, 0.12);
  animation: bob 3.4s ease-in-out infinite;
}

@keyframes bob {
  0%,
  100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

.card {
  position: relative;
  width: 320px;
  background: #fffdf9;
  border-radius: 32px;
  overflow: hidden;
  box-shadow:
    0 30px 60px -20px rgba(43, 33, 38, 0.35),
    0 10px 20px -8px rgba(43, 33, 38, 0.15);
  animation: card-in 700ms cubic-bezier(0.22, 1, 0.36, 1) both;
  transition:
    opacity 300ms ease,
    transform 300ms ease;
}

.card-leaving {
  opacity: 0;
  transform: scale(0.96);
}

@keyframes card-in {
  from {
    opacity: 0;
    transform: translateY(24px) scale(0.97);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.hero {
  position: relative;
  height: 210px;
  overflow: hidden;
}

.blob {
  position: absolute;
  will-change: border-radius, transform;
}

.blob-coral {
  top: -60px;
  left: -70px;
  width: 260px;
  height: 260px;
  background: #ff8d7d;
  border-radius: 42% 58% 68% 32% / 45% 40% 60% 55%;
  animation: morph-a 9s ease-in-out infinite;
}

.blob-plum {
  top: -40px;
  left: -20px;
  width: 300px;
  height: 300px;
  background: #55284a;
  border-radius: 60% 40% 30% 70% / 50% 60% 40% 50%;
  animation: morph-b 11s ease-in-out infinite;
}

.blob-mustard {
  top: 10px;
  right: -90px;
  width: 220px;
  height: 220px;
  background: #e1d26a;
  border-radius: 55% 45% 40% 60% / 60% 45% 55% 40%;
  z-index: 1;
  animation: morph-c 8s ease-in-out infinite;
}

@keyframes morph-a {
  0%,
  100% {
    border-radius: 42% 58% 68% 32% / 45% 40% 60% 55%;
    transform: rotate(0deg);
  }
  50% {
    border-radius: 55% 45% 40% 60% / 55% 50% 50% 45%;
    transform: rotate(6deg);
  }
}
@keyframes morph-b {
  0%,
  100% {
    border-radius: 60% 40% 30% 70% / 50% 60% 40% 50%;
  }
  50% {
    border-radius: 40% 60% 55% 45% / 40% 45% 55% 60%;
  }
}
@keyframes morph-c {
  0%,
  100% {
    border-radius: 55% 45% 40% 60% / 60% 45% 55% 40%;
    transform: translateY(0);
  }
  50% {
    border-radius: 45% 55% 60% 40% / 45% 55% 45% 55%;
    transform: translateY(8px);
  }
}

.hero-title {
  position: absolute;
  left: 26px;
  top: 66px;
  z-index: 5;
  font-family: "Fraunces", serif;
  font-weight: 700;
  font-size: 25px;
  line-height: 1.15;
  color: #fff;
  text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
}

.form-area {
  position: relative;
  padding: 30px 26px 30px;
}

.field {
  position: relative;
  margin-bottom: 28px;
}

.field input {
  width: 100%;
  border: none;
  border-bottom: 1.5px solid #e4ddd1;
  padding: 8px 22px 10px 0;
  font-family: "Nunito Sans", sans-serif;
  font-size: 15px;
  color: #2b2126;
  background: transparent;
  outline: none;
  transition: border-color 200ms ease;
}

.field label {
  position: absolute;
  left: 0;
  top: 8px;
  font-size: 15px;
  color: #a69a8c;
  pointer-events: none;
  transition:
    transform 180ms ease,
    font-size 180ms ease,
    color 180ms ease;
}

.field input:focus,
.field input:not(:placeholder-shown) {
  border-bottom-color: #55284a;
}

.field input:focus ~ label,
.field input:not(:placeholder-shown) ~ label {
  transform: translateY(-20px);
  font-size: 11.5px;
  color: #55284a;
  font-weight: 700;
  letter-spacing: 0.02em;
}

.field .underline-fill {
  position: absolute;
  bottom: 0;
  left: 0;
  height: 1.5px;
  width: 0;
  background: #55284a;
  transition: width 250ms ease;
}
.field input:focus ~ .underline-fill,
.field input:not(:placeholder-shown) ~ .underline-fill {
  width: 100%;
}

.toggle-eye {
  position: absolute;
  right: 0;
  top: 6px;
  background: none;
  border: none;
  cursor: pointer;
  color: #a69a8c;
  padding: 4px;
  transition: color 150ms ease;
}
.toggle-eye:hover,
.toggle-eye.active {
  color: #55284a;
}

.signin-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: 38px;
}

.signin-label {
  font-family: "Fraunces", serif;
  font-weight: 600;
  font-size: 18px;
  color: #2b2126;
}

.signin-btn {
  position: relative;
  width: 56px;
  height: 56px;
  border-radius: 50%;
  border: none;
  background: #55284a;
  color: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 10px 20px -6px rgba(85, 40, 74, 0.55);
  transition:
    transform 200ms cubic-bezier(0.34, 1.56, 0.64, 1),
    box-shadow 200ms ease;
}

.signin-btn:hover:not(:disabled) {
  transform: scale(1.06);
  box-shadow: 0 14px 26px -6px rgba(85, 40, 74, 0.6);
}
.signin-btn:active:not(:disabled) {
  transform: scale(0.94);
}
.signin-btn:disabled {
  cursor: not-allowed;
}

.signin-btn .arrow-icon {
  transition:
    opacity 150ms ease,
    transform 200ms ease;
}
.signin-btn:hover:not(:disabled) .arrow-icon {
  transform: translateX(3px);
}
.signin-btn.loading .arrow-icon {
  opacity: 0;
}

.spinner {
  position: absolute;
  width: 18px;
  height: 18px;
  border: 2.5px solid rgba(255, 255, 255, 0.3);
  border-top-color: #fff;
  border-radius: 50%;
  opacity: 0;
  animation: spin 700ms linear infinite;
}
.signin-btn.loading .spinner {
  opacity: 1;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.toast {
  position: absolute;
  left: 50%;
  bottom: 20px;
  transform: translateX(-50%);
  background: #c0392b;
  color: #fff;
  font-size: 12.5px;
  font-weight: 600;
  padding: 9px 16px;
  border-radius: 999px;
  white-space: nowrap;
  box-shadow: 0 8px 18px -6px rgba(192, 57, 43, 0.5);
}

.toast-enter {
  animation: toast-in 200ms ease-out;
}
.toast-leave {
  animation: toast-in 150ms ease-in reverse;
}
@keyframes toast-in {
  from {
    opacity: 0;
    transform: translateX(-50%) translateY(8px);
  }
  to {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
  }
}

/* ===== Overlay transisi saat proses login ===== */
.cover-transition {
  position: fixed;
  inset: 0;
  z-index: 9999;
  overflow: hidden;
  pointer-events: none;
}

.cover-blob {
  position: absolute;
  bottom: -10%;
  right: -10%;
  width: 220px;
  height: 220px;
  border-radius: 50%;
  transform: scale(0);
  transform-origin: bottom right;
  animation: blob-cover 1200ms cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

.cover-blob-1 {
  background: #55284a;
  animation-delay: 0ms;
}
.cover-blob-2 {
  background: #e1d26a;
  animation-delay: 60ms;
}
.cover-blob-3 {
  background: #ff8d7d;
  animation-delay: 120ms;
}

@keyframes blob-cover {
  0% {
    transform: scale(0);
    border-radius: 50%;
  }
  100% {
    transform: scale(30);
    border-radius: 40% 60% 55% 45% / 45% 40% 60% 55%;
  }
}
</style>
