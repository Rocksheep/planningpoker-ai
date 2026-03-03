<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

type SessionJoinView = {
    title: string;
    joinCode: string;
    continueUrl: string;
    rememberedDisplayName: string | null;
};

const props = defineProps<{
    session: SessionJoinView;
}>();

const form = useForm({
    display_name: props.session.rememberedDisplayName ?? '',
});

const shouldShowNameForm = ref(props.session.rememberedDisplayName === null);
const continueForm = useForm({});

const submit = (): void => {
    form.post(`/sessions/${props.session.joinCode}/join`);
};

const useDifferentName = (): void => {
    shouldShowNameForm.value = true;
};

const continueAsRemembered = (): void => {
    continueForm.post(props.session.continueUrl);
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
            <p v-if="shouldShowNameForm" class="mt-2 text-sm text-slate-600">
                Enter your display name before joining this room.
            </p>
            <p v-else class="mt-2 text-sm text-slate-600">
                Welcome back,
                <span class="font-semibold text-slate-900">{{
                    session.rememberedDisplayName
                }}</span
                >. Continue to join instantly or use a different name.
            </p>

            <div
                v-if="!shouldShowNameForm"
                class="mt-8 space-y-3 rounded-xl border border-cyan-200 bg-cyan-50 p-4"
            >
                <button
                    type="button"
                    :disabled="continueForm.processing"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800"
                    @click="continueAsRemembered"
                >
                    {{
                        continueForm.processing
                            ? 'Joining session...'
                            : `Continue as ${session.rememberedDisplayName}`
                    }}
                </button>

                <button
                    type="button"
                    class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                    @click="useDifferentName"
                >
                    Use a different name
                </button>
            </div>

            <form v-else class="mt-8 space-y-4" @submit.prevent="submit">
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
                            : 'Save and continue'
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
