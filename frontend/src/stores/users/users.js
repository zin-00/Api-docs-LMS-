// stores/users.js
import { defineStore } from "pinia";
import axios from "axios";
import { ref } from "vue";
import { useApiUrl } from "@/api/api";

export const useUsers = defineStore("users", () => {
  const { api } = useApiUrl();

  const isLoading = ref(false);
  const usersData = ref([]); // IMPORTANT: initialize as []

  const get_users = async () => {
    try {
      isLoading.value = true;
      const response = await axios.get(`${api}/users`);
      usersData.value = response.data.users || []; // fallback empty array
    } catch (err) {
      console.error("Error fetching users:", err);
      usersData.value = []; // ensure never undefined
    } finally {
      isLoading.value = false;
    }
  };

  return { isLoading, usersData, get_users };
});
