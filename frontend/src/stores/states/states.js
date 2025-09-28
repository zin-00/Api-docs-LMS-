import { defineStore } from "pinia";
import {ref} from "vue";

export const useReactive = defineStore('reactive', () => {
    // Boolean
    const isLoading = ref(false);

    // Array Data
    const usersData = ref([]);



    return{
        // Boolean
        isLoading,

        // Array Data
        users
    
    
    }
});