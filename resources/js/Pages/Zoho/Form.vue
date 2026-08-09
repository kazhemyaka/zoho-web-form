<script setup>
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { Head, useForm, usePage } from "@inertiajs/vue3";
import { computed } from "vue";

const props = defineProps({
    defaultValues: {
        type: Object,
        default: () => ({
            deal_name: "",
            deal_stage: "",
            deal_closing_date: "",
            account_name: "",
            account_website: "",
            account_phone: "",
        }),
    },
});

const form = useForm({
    deal_name: props.defaultValues.deal_name,
    deal_stage: props.defaultValues.deal_stage,
    deal_closing_date: props.defaultValues.deal_closing_date,
    account_name: props.defaultValues.account_name,
    account_website: props.defaultValues.account_website,
    account_phone: props.defaultValues.account_phone,
});

const page = usePage();

const successMessage = computed(() => page.props.flash?.success ?? "");
const errorMessage = computed(() => page.props.flash?.error ?? "");

const dealStages = [
    "Qualification",
    "Needs Analysis",
    "Value Proposition",
    "Identify Decision Makers",
    "Proposal/Price Quote",
    "Negotiation/Review",
    "Closed Won",
    "Closed Lost",
    "Closed Lost to Competition",
];

const submit = () => {
    form.post(route("zoho.store"), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Zoho CRM Form" />

    <div class="min-h-screen bg-stone-50 text-stone-900">
        <div
            class="mx-auto flex min-h-screen max-w-2xl items-center px-4 py-12 sm:px-6 lg:px-8"
        >
            <section
                class="w-full rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8"
            >
                <div class="mb-8">
                    <h1
                        class="mt-2 text-2xl font-semibold tracking-tight text-stone-900 sm:text-3xl"
                    >
                        Create an Account and Deal
                    </h1>
                    <p
                        class="mt-3 text-sm leading-6 text-stone-600 sm:text-base"
                    >
                        Enter the details below and the backend will create both
                        records in Zoho CRM.
                    </p>
                </div>

                <div
                    v-if="successMessage"
                    class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
                >
                    {{ successMessage }}
                </div>

                <div
                    v-if="errorMessage"
                    class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"
                >
                    {{ errorMessage }}
                </div>

                <form class="space-y-5" @submit.prevent="submit">
                    <div>
                        <InputLabel
                            for="deal_name"
                            value="Deal Name"
                            class="text-stone-700"
                        />
                        <TextInput
                            id="deal_name"
                            v-model="form.deal_name"
                            type="text"
                            class="mt-2 block w-full border-stone-300 bg-white text-stone-900 shadow-sm focus:border-stone-400 focus:ring-stone-400"
                            autocomplete="off"
                        />
                        <InputError
                            class="mt-2"
                            :message="form.errors.deal_name"
                        />
                    </div>

                    <div>
                        <InputLabel
                            for="deal_stage"
                            value="Deal Stage"
                            class="text-stone-700"
                        />
                        <select
                            id="deal_stage"
                            v-model="form.deal_stage"
                            class="mt-2 block w-full rounded-md border-stone-300 bg-white text-stone-900 shadow-sm focus:border-stone-400 focus:ring-stone-400"
                        >
                            <option value="" disabled>Select deal stage</option>
                            <option
                                v-for="stage in dealStages"
                                :key="stage"
                                :value="stage"
                            >
                                {{ stage }}
                            </option>
                        </select>
                        <InputError
                            class="mt-2"
                            :message="form.errors.deal_stage"
                        />
                    </div>

                    <div>
                        <InputLabel
                            for="deal_closing_date"
                            value="Closing Date"
                            class="text-stone-700"
                        />
                        <TextInput
                            id="deal_closing_date"
                            v-model="form.deal_closing_date"
                            type="date"
                            class="mt-2 block w-full border-stone-300 bg-white text-stone-900 shadow-sm focus:border-stone-400 focus:ring-stone-400"
                            autocomplete="off"
                        />
                        <InputError
                            class="mt-2"
                            :message="form.errors.deal_closing_date"
                        />
                    </div>

                    <div>
                        <InputLabel
                            for="account_name"
                            value="Account Name"
                            class="text-stone-700"
                        />
                        <TextInput
                            id="account_name"
                            v-model="form.account_name"
                            type="text"
                            class="mt-2 block w-full border-stone-300 bg-white text-stone-900 shadow-sm focus:border-stone-400 focus:ring-stone-400"
                            autocomplete="off"
                        />
                        <InputError
                            class="mt-2"
                            :message="form.errors.account_name"
                        />
                    </div>

                    <div>
                        <InputLabel
                            for="account_website"
                            value="Account Website"
                            class="text-stone-700"
                        />
                        <TextInput
                            id="account_website"
                            v-model="form.account_website"
                            type="url"
                            placeholder="https://example.com"
                            class="mt-2 block w-full border-stone-300 bg-white text-stone-900 shadow-sm focus:border-stone-400 focus:ring-stone-400"
                            autocomplete="off"
                        />
                        <InputError
                            class="mt-2"
                            :message="form.errors.account_website"
                        />
                    </div>

                    <div>
                        <InputLabel
                            for="account_phone"
                            value="Account Phone"
                            class="text-stone-700"
                        />
                        <TextInput
                            id="account_phone"
                            v-model="form.account_phone"
                            type="text"
                            placeholder="+1 555 123 4567"
                            inputmode="tel"
                            class="mt-2 block w-full border-stone-300 bg-white text-stone-900 shadow-sm focus:border-stone-400 focus:ring-stone-400"
                            autocomplete="off"
                        />
                        <InputError
                            class="mt-2"
                            :message="form.errors.account_phone"
                        />
                    </div>

                    <div class="pt-2">
                        <PrimaryButton
                            :disabled="form.processing"
                            class="w-full justify-center bg-stone-900 text-white hover:bg-stone-800 focus:bg-stone-800 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span v-if="form.processing"
                                >Creating records...</span
                            >
                            <span v-else>Submit to Zoho CRM</span>
                        </PrimaryButton>
                    </div>
                </form>
            </section>
        </div>
    </div>
</template>
