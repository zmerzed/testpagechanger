<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const users = ref([]);
const page = ref(1);
const perPage = ref(10);
const lastPage = ref(1);
const loading = ref(false);

// modal state
const showModal = ref(false);
const selectedUser = ref(null);

const fetchUsers = async () => {
    loading.value = true;
    try {
        const { data } = await axios.get('/users/list', {
            params: { page: page.value, perPage: perPage.value },
        });
        users.value = data.data;
        page.value = data.current_page;
        lastPage.value = data.last_page;
    } finally {
        loading.value = false;
    }
};

const nextPage = () => {
    if (page.value < lastPage.value) {
        page.value++;
        fetchUsers();
    }
};

const prevPage = () => {
    if (page.value > 1) {
        page.value--;
        fetchUsers();
    }
};

// =========================
// OPEN CONFIRM MODAL
// =========================
const confirmUser = (user) => {
    selectedUser.value = user;
    showModal.value = true;
};

// =========================
// SEND AJAX APPROVAL
// =========================
const approveUser = async () => {
    if (!selectedUser.value) return;

    await axios.post(`/users/${selectedUser.value.id}/confirm`);
    showModal.value = false;
    fetchUsers(); // refresh table
};

onMounted(fetchUsers);
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Users</h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Confirmed</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Email Verified At
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="user in users" :key="user.id">
                                <td class="px-6 py-4 whitespace-nowrap">{{ user.id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ user.name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ user.email }}</td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ user.role }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="user.is_confirmed ? 'text-green-600' : 'text-red-600'">
                                        {{ user.is_confirmed ? 'YES' : 'NO' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span v-if="user.email_verified_at">
                                        {{ new Date(user.email_verified_at).toLocaleDateString() }}
                                    </span>
                                    <span v-else class="text-red-600 font-semibold">
                                        Not Verified
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <button
                                        v-if="!user.is_confirmed"
                                        class="px-4 py-1 bg-blue-600 text-white rounded text-sm"
                                        @click="confirmUser(user)"
                                    >
                                        Confirm
                                    </button>

                                    <span v-else class="text-gray-500 text-sm">Approved</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- PAGINATION -->
                    <div class="mt-4 flex justify-between">
                        <button @click="prevPage" :disabled="page <= 1" class="px-4 py-2 bg-gray-300 rounded disabled:opacity-50">Previous</button>
                        <span>Page {{ page }} of {{ lastPage }}</span>
                        <button @click="nextPage" :disabled="page >= lastPage" class="px-4 py-2 bg-gray-300 rounded disabled:opacity-50">Next</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center">
            <div class="bg-white p-6 rounded shadow-lg w-80">
                <h2 class="text-lg font-bold mb-3">Confirm this user?</h2>
                <p class="mb-4">{{ selectedUser?.name }} will be approved.</p>

                <div class="flex justify-end gap-2">
                    <button class="px-3 py-1 border rounded" @click="showModal=false">Cancel</button>
                    <button @click="approveUser" class="px-3 py-1 bg-green-600 text-white rounded">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
