<template>
  <div>
    <v-form @submit.prevent="submit">
      <v-text-field
        v-model="form.email"
        label="Correo electrónico"
        variant="outlined"
        :error-messages="v$.email.$errors.map((e) => e.$message)"
        @blur="v$.email.$touch"
        prepend-inner-icon="mdi-email-outline"
        class="mb-4"
        clearable
        density="comfortable"
      />

      <v-text-field
        v-model="form.password"
        label="Contraseña"
        variant="outlined"
        :error-messages="v$.password.$errors.map((e) => e.$message)"
        @blur="v$.password.$touch"
        type="password"
        prepend-inner-icon="mdi-lock-outline"
        class="mb-4"
        clearable
        density="comfortable"
      />

      <v-btn
        type="submit"
        color="primary"
        block
        class="mt-6 login-btn"
        size="large"
      >
        Continuar
      </v-btn>
    </v-form>
  </div>
</template>

<script setup>
import { reactive } from "vue";
import { router } from "@inertiajs/vue3";
import { useVuelidate } from "@vuelidate/core";
import { required, email } from "@vuelidate/validators";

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
