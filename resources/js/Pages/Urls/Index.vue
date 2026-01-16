<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import UrlFormModal from '@/Components/Urls/UrlFormModal.vue'

const urls = ref([])
const page = ref(1)
const perPage = ref(10)
const lastPage = ref(1)
const loading = ref(false)

const showModal = ref(false)
const isEdit = ref(false)
const selectedUrl = ref(null)
const formErrors = ref({})

const delay = (ms = 300) => new Promise(resolve => setTimeout(resolve, ms))

const fetchUrls = async () => {
    loading.value = true

    try {
        const [{ data }] = await Promise.all([
            axios.get('/urls/list', {
                params: {
                    page: page.value,
                    perPage: perPage.value,
                },
            }),
            delay(),
        ])

        urls.value = data.data
        page.value = data.current_page
        lastPage.value = data.last_page
    } finally {
        loading.value = false
    }
}

const openCreate = () => {
    formErrors.value = {}
    isEdit.value = false
    selectedUrl.value = null
    showModal.value = true
}

const openEdit = (url) => {
    formErrors.value = {}
    isEdit.value = true
    selectedUrl.value = url
    showModal.value = true
}

const save = async (payload) => {
    formErrors.value = {}
    
    try {
        if (isEdit.value) {
            await axios.put(`/urls/${payload.id}`, payload)
        } else {
            await axios.post('/urls', payload)
        }

        showModal.value = false
        fetchUrls()
    } catch (e) {
        console.log(e.response.data)
        if (e.response?.status === 422) {
            formErrors.value = e.response.data.errors
        } else {
            throw e
        }
    }
}


const paginationLinks = computed(() => {
    const links = []
    const delta = 2

    const left = Math.max(2, page.value - delta)
    const right = Math.min(lastPage.value - 1, page.value + delta)

    links.push(1)

    if (left > 2) links.push('...')

    for (let i = left; i <= right; i++) {
        links.push(i)
    }

    if (right < lastPage.value - 1) links.push('...')

    if (lastPage.value > 1) links.push(lastPage.value)

    return links
})

const goToPage = (p) => {
    if (p !== page.value && !loading.value) {
        page.value = p
        fetchUrls()
    }
}

const prevPage = () => {
    if (page.value > 1 && !loading.value) {
        page.value--
        fetchUrls()
    }
}

const nextPage = () => {
    if (page.value < lastPage.value && !loading.value) {
        page.value++
        fetchUrls()
    }
}


onMounted(fetchUrls)
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">URLs</h2>

                <button
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                    @click="openCreate"
                >
                    + Add URL
                </button>
            </div>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg p-4 relative">

                    <!-- Fade loading overlay -->
                    <transition name="fade">
                        <div
                            v-if="loading"
                            class="absolute inset-0 bg-white/60 flex items-center justify-center z-10"
                        >
                            <span class="text-gray-500 text-sm">Loading…</span>
                        </div>
                    </transition>

                    <table
                        class="min-w-full divide-y divide-gray-200 transition-opacity duration-300"
                        :class="{ 'opacity-40': loading }"
                    >
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase">URL</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase">
                                    Check Interval
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase">
                                    Notes
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase">Active</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="url in urls" :key="url.id">
                                <td class="px-6 py-4">{{ url.id }}</td>
                                <td class="px-6 py-4 break-all">{{ url.url }}</td>
                                <td class="px-6 py-4">{{ url.email ?? '-' }}</td>
                                <td class="px-6 py-4">{{ url.check_interval }}</td>
                                <td class="px-6 py-4">{{ url.notes }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="url.active ? 'text-green-600' : 'text-red-600'"
                                    >
                                        {{ url.active ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button
                                        class="text-blue-600 hover:underline"
                                        @click="openEdit(url)"
                                    >
                                        Edit
                                    </button>
                                </td>
                            </tr>

                            <tr v-if="!urls.length && !loading">
                                <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                                    No URLs found.
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="mt-6 flex justify-center items-center gap-1">
                        <button
                            @click="prevPage"
                            :disabled="page === 1"
                            class="px-2 py-1 rounded border text-sm disabled:opacity-50"
                        >
                            &lt;
                        </button>

                        <button
                            v-for="(p, index) in paginationLinks"
                            :key="index"
                            @click="typeof p === 'number' && goToPage(p)"
                            class="px-3 py-1 rounded border text-sm"
                            :disabled="p === '...'"
                            :class="{
                                'bg-blue-600 text-white border-blue-600': p === page,
                                'cursor-default opacity-60': p === '...',
                                'hover:bg-gray-100': typeof p === 'number' && p !== page,
                            }"
                        >
                            {{ p }}
                        </button>

                        <button
                            @click="nextPage"
                            :disabled="page === lastPage"
                            class="px-2 py-1 rounded border text-sm disabled:opacity-50"
                        >
                            &gt;
                        </button>
                    </div>
                </div>
            </div>
        </div>

    <UrlFormModal
        :show="showModal"
        :isEdit="isEdit"
        :urlData="selectedUrl"
        :errors="formErrors"
        @close="showModal = false"
        @submit="save"
    />
    </AuthenticatedLayout>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.25s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
