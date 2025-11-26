<template>
  <layout>
    <div>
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

            <div class="input-group">
              <label>Contraseña</label>
              <input
                v-model="form.password"
                type="password"
                placeholder="*********"
                @blur="v$.password.$touch"
              />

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
import { reactive } from "vue";
import { router } from "@inertiajs/vue3";
import { useVuelidate } from "@vuelidate/core";
import { required, email } from "@vuelidate/validators";
import { mdiAccount, mdiHome } from "@mdi/js";

const form = reactive({
  email: "",
  password: "",
});

const rules = {
  email: { required, email },
  password: { required },
};

const v$ = useVuelidate(rules, form);

const submit = async () => {
  const result = await v$.value.$validate();

  if (!result) {
    console.log("Invalid form");
    return;
  }

  router.post(route("login"), {
    email: form.email,
    password: form.password,
  });
};
</script>

<style>
</style>
