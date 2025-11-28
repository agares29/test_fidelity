<template>
  <layout>
    <div class="login-background">
      <div class="login-wrapper">
        <div class="login-card">
          <div class="login-title">
            <img
              :src="'/images/logo-conecta.png'"
              class="logo"
              alt="Conecta Logo"
            />
          </div>

          <form @submit.prevent="submit">
            <div class="input-group">
              <label>Correo electrónico</label>
              <input
                v-model="form.email"
                type="email"
                placeholder="test@gmail.com"
                @blur="v$.email.$touch"
              />

              <div v-if="v$.email.$error" class="error-text">
                <div v-for="e in v$.email.$errors" :key="e.$uid">
                  {{ e.$message }}
                </div>
              </div>
            </div>

            <div class="input-group" style="position: relative">
              <label>Contraseña</label>
              <input
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="*********"
                @blur="v$.password.$touch"
                style="padding-right: 40px"
              />
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="eye-toggle"
                aria-label="Mostrar/Ocultar contraseña"
              >
                <svg
                  class="w-6 h-6 text-gray-800"
                  aria-hidden="true"
                  xmlns="http://www.w3.org/2000/svg"
                  width="24"
                  height="24"
                  fill="none"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke="currentColor"
                    stroke-width="2"
                    d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z"
                  />
                  <path
                    stroke="currentColor"
                    stroke-width="2"
                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"
                  />
                </svg>
              </button>
              <div v-if="v$.password.$error" class="error-text">
                <div v-for="e in v$.password.$errors" :key="e.$uid">
                  {{ e.$message }}
                </div>
              </div>
            </div>

            <div class="mb-3">
              <a href="#" class="login-small">Olvidé mi contraseña</a>
            </div>

            <div class="mb-5">
              <a href="#" class="login-small decoration-none">
                ¿Necesitas ayuda?
              </a>
            </div>
            <div class="alert-input">
              <span class="alert-icon"></span>
              <span class="alert-text">Contraseña incorrecta.</span>
            </div>

            <div class="text-right">
              <button class="btn-login" type="submit">Continuar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </layout>
</template>

<script setup>
import { reactive, onMounted } from "vue";
import { router } from "@inertiajs/vue3";
import axios from "axios";
import { useVuelidate } from "@vuelidate/core";
import { required, email } from "@vuelidate/validators";
import { pushToDataLayer } from "../utils/dataLayer";

const form = reactive({
  email: "gerardo.lopez@correo.com",
  password: "ST6CGnDqyReAjrn",
});

const rules = {
  email: { required, email },
  password: { required },
};

onMounted(() => {
  pushToDataLayer({
    event: "page_view_custom",
    page_url: route("show-login-form"),
    page_name: "Login",
  });
});

const v$ = useVuelidate(rules, form);

const submit = async () => {
  const result = await v$.value.$validate();

  if (!result) {
    console.log("Invalid form");
    return;
  }

  router.post(
    route("login"),
    {
      email: form.email,
      password: form.password,
    },
    {
      onSuccess: () => {
        console.log("Login successful");
      },
      onError: (errors) => {
        console.log("Login failed", errors);
      },
    }
  );
};
</script>
