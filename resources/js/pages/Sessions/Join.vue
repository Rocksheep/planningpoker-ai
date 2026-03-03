<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

type SessionJoinView = {
    title: string;
    joinCode: string;
};

const props = defineProps<{
    session: SessionJoinView;
}>();

const form = useForm({
    display_name: '',
});

const submit = (): void => {
    form.post(`/sessions/${props.session.joinCode}/join`);
};
</script>

<template>
    <Head :title="`Join ${session.title}`" />

    <div
        class="flex min-h-screen items-center justify-center bg-gradient-to-br from-cyan-50 via-white to-emerald-100 p-6"
    >
        <main
            class="w-full max-w-lg rounded-2xl bg-white p-8 shadow-xl ring-1 ring-slate-200"
        >
            <p
                class="text-sm font-semibold tracking-[0.2em] text-cyan-700 uppercase"
            >
                Join session
            </p>
            <h1 class="mt-3 text-3xl font-semibold text-slate-900">
                {{ session.title }}
            </h1>
            <p class="mt-2 text-sm text-slate-600">
                Enter your display name before joining this room.
            </p>

            <form class="mt-8 space-y-4" @submit.prevent="submit">
                <label
                    class="block text-sm font-medium text-slate-700"
                    for="display_name"
                >
                    Display name
                </label>
                <input
                    id="display_name"
                    v-model="form.display_name"
                    type="text"
                    maxlength="60"
                    autocomplete="nickname"
                    placeholder="Your name"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-slate-900 shadow-sm transition outline-none focus:border-cyan-600 focus:ring-2 focus:ring-cyan-600/20"
                />
                <p
                    v-if="form.errors.display_name"
                    class="text-sm text-rose-600"
                >
                    {{ form.errors.display_name }}
                </p>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:bg-slate-500"
                >
                    {{
                        form.processing
                            ? 'Joining session...'
                            : 'Continue to session'
                    }}
                </button>
            </form>

            <Link
                href="/"
                class="mt-6 inline-flex text-sm font-medium text-cyan-700 underline underline-offset-4"
            >
                Back to home
            </Link>
        </main>
    </div>
</template>
