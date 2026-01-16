<script setup>
import { ref, watch, computed } from 'vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
    show: Boolean,
    isEdit: Boolean,
    urlData: Object,
    errors: {
        type: Object,
        default: () => ({}),
    },
})

const emit = defineEmits(['close', 'submit'])

const form = ref({
    id: null,
    url: '',
    email: '',
    notes: '',
    active: true,
    check_interval: null,
})

watch(
    () => props.show,
    (show) => {
        if (show) {
            if (props.urlData) {
                Object.assign(form.value, props.urlData)
            } else {
                form.value = {
                    id: null,
                    url: '',
                    email: '',
                    notes: '',
                    active: true,
                    check_interval: null,
                }
            }
        }
    }
)

const submit = () => {
    emit('submit', { ...form.value })
}

const hasError = (field) => !!props.errors[field]
</script>

<template>
    <Modal :show="show" @close="emit('close')">
        <div class="p-6">
            <h2 class="text-lg font-semibold mb-4">
                {{ isEdit ? 'Edit URL' : 'Create URL' }}
            </h2>

            <!-- URL -->
            <div class="mb-4">
                <label class="block text-sm font-medium">URL</label>
                <input
                    v-model="form.url"
                    type="text"
                    class="mt-1 w-full rounded border"
                    :class="hasError('url') ? 'border-red-500' : 'border-gray-300'"
                />
                <p v-if="errors.url" class="text-sm text-red-600 mt-1">
                    {{ errors.url[0] }}
                </p>
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium">Email</label>
                <input
                    v-model="form.email"
                    type="email"
                    class="mt-1 w-full rounded border"
                    :class="hasError('email') ? 'border-red-500' : 'border-gray-300'"
                />
                <p v-if="errors.email" class="text-sm text-red-600 mt-1">
                    {{ errors.email[0] }}
                </p>
            </div>

            <!-- Check Interval -->
            <div class="mb-4">
                <label class="block text-sm font-medium">
                    Check Interval (minutes)
                </label>
                <input
                    v-model="form.check_interval"
                    type="number"
                    min="1"
                    class="mt-1 w-full rounded border"
                    :class="hasError('check_interval') ? 'border-red-500' : 'border-gray-300'"
                />
                <p v-if="errors.check_interval" class="text-sm text-red-600 mt-1">
                    {{ errors.check_interval[0] }}
                </p>
            </div>

            <!-- Notes -->
            <div class="mb-4">
                <label class="block text-sm font-medium">Notes</label>
                <textarea
                    v-model="form.notes"
                    class="mt-1 w-full rounded border"
                    :class="hasError('notes') ? 'border-red-500' : 'border-gray-300'"
                />
                <p v-if="errors.notes" class="text-sm text-red-600 mt-1">
                    {{ errors.notes[0] }}
                </p>
            </div>

            <!-- Active -->
            <div class="mb-4 flex items-center gap-2">
                <input type="checkbox" v-model="form.active" />
                <label class="text-sm">Active</label>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2">
                <button
                    class="px-4 py-2 bg-gray-300 rounded"
                    @click="emit('close')"
                >
                    Cancel
                </button>

                <button
                    class="px-4 py-2 bg-blue-600 text-white rounded"
                    @click="submit"
                >
                    Save
                </button>
            </div>
        </div>
    </Modal>
</template>
