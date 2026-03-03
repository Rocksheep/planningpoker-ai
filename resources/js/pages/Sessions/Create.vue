<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
});

const submit = (): void => {
    form.post('/sessions');
};
</script>

<template>
    <Head title="Create Session" />

    <div
        class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-50 via-teal-50 to-cyan-100 p-6"
    >
        <main
            class="w-full max-w-xl rounded-2xl bg-white p-8 shadow-xl ring-1 ring-slate-200"
        >
            <p
                class="text-sm font-semibold tracking-[0.2em] text-teal-700 uppercase"
            >
                Planning Poker
            </p>
            <h1 class="mt-3 text-3xl font-semibold text-slate-900">
                Start a new session
            </h1>
            <p class="mt-2 text-sm text-slate-600">
                Create a room, share the join code, and start estimating.
            </p>

            <form class="mt-8 space-y-4" @submit.prevent="submit">
                <label
                    class="block text-sm font-medium text-slate-700"
                    for="title"
                    >Session title</label
                >
                <input
                    id="title"
                    v-model="form.title"
                    type="text"
                    maxlength="120"
                    placeholder="Sprint 12 - Story Estimation"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-slate-900 shadow-sm transition outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20"
                />
                <p v-if="form.errors.title" class="text-sm text-rose-600">
                    {{ form.errors.title }}
                </p>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:bg-slate-500"
                >
                    {{
                        form.processing
                            ? 'Creating session...'
                            : 'Create session'
                    }}
                </button>
            </form>
        </main>
    </div>
</template>
