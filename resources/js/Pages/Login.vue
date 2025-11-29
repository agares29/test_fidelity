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
                  {{ t("validation." + e.$validator) }}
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
                style="top: 34px"
              >
                <EyeIcon v-if="!showPassword" />
                <EyeClosedIcon v-if="showPassword" />
              </button>

              <div v-if="v$.password.$error" class="error-text">
                <div v-for="e in v$.password.$errors" :key="e.$uid">
                  {{ t("validation." + e.$validator) }}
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

            <div class="alert-input" v-if="loginError != ''">
              <span class="alert-icon"></span>
              <span class="alert-text">{{ loginError }}</span>
            </div>

            <div class="text-right">
              <button class="btn-login" type="submit">
                {{ continueText }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </layout>
</template>

<script setup>
import { ref, reactive, onMounted } from "vue";
import { router } from "@inertiajs/vue3";
import axios from "axios";
import { useVuelidate } from "@vuelidate/core";
import { required, email } from "@vuelidate/validators";
import { pushToDataLayer } from "../utils/dataLayer";
import EyeIcon from "../components/icons/Eye.vue";
import EyeClosedIcon from "../components/icons/EyeClosed.vue";

import { useI18n } from "vue-i18n";
const { t } = useI18n();

const showPassword = ref(false);

const continueText = ref("Continuar");

const form = reactive({
  email: "gerardo.lopez@correo.com",
  password: "ST6CGnDqyReAjrn",
});

const rules = {
  email: { required, email },
  password: { required },
};

const v$ = useVuelidate(rules, form);

onMounted(() => {
  pushToDataLayer({
    event: "page_view_custom",
    page_url: route("show-login-form"),
    page_name: "Login",
  });
});

const loginError = ref("");

const submit = async () => {
  const result = await v$.value.$validate();

  if (!result) {
    console.log("Invalid form");
    return;
  }

  continueText.value = "Cargando...";

  router.post(
    route("login"),
    {
      email: form.email,
      password: form.password,
    },
    {
      preserveScroll: true,
      onSuccess: () => {
        pushToDataLayer({
          event: "cta_click",
          status: "login",
        });
      },
      onError: (errors) => {
        continueText.value = "Continuar";
        loginError.value = errors.login_error;
        sessionStorage.clear();
      },
    }
  );
};
</script>
