<script setup>
import { UserSettings } from '@/Components/features/user';
import { FormInput, FormSelect } from '@/Components/forms/elements';
import {
    faAddressCard,
    faCircle,
    faCircleXmark,
} from '@fortawesome/free-solid-svg-icons';
import {
    FontAwesomeIcon,
    FontAwesomeLayers,
    FontAwesomeLayersText,
} from '@fortawesome/vue-fontawesome';
import { Head, router, useForm } from '@inertiajs/vue3';

defineProps({
    mutes: {
        type: Object,
    },

    reasons: {
        type: Object,
    },
});

const form = useForm({
    reason_id: '',
    id64: '',
}).withPrecognition('post', route('user.setting.mutes.store'));

const submit = () =>
    form.submit({
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });

const destroy = (mute) => {
    if (
        window.confirm(
            'Are you sure you want to remove this mute?' +
                (mute.relations.characters.length
                    ? '\n\nLast active: ' +
                      mute.relations.characters.filter(
                          (e) =>
                              Math.max(
                                  ...mute.relations.characters.map(
                                      (e) => new Date(e.last_seen_at),
                                  ),
                              ) === new Date(e.last_seen_at).getTime(),
                      )[0].formatted_last_seen_at
                    : ''),
        )
    ) {
        router.delete(route('user.setting.mutes.destroy', mute.id));
    }
};
</script>

<template>
    <Head title="Settings &dash; Mutes" />

    <UserSettings heading="Mutes">
        <form
            class="grid auto-rows-min grid-cols-[1fr_130px_auto] grid-rows-[auto_auto] gap-x-2"
            @submit.prevent="submit"
        >
            <FormInput
                id="id64"
                type="text"
                class="!border-transparent"
                placeholder="GUID"
                :error="form.errors.id64"
                v-model="form.id64"
                required
                @blur="
                    form.id64 ? form.validate('id64') : form.forgetError('id64')
                "
            >
                <FontAwesomeIcon
                    class="text-neutral-500 max-md:!hidden"
                    :icon="faAddressCard"
                    size="sm"
                />
            </FormInput>

            <FormSelect
                class="!border-transparent"
                :error="form.errors.reason_id"
                v-model="form.reason_id"
                required
                :title="
                    (form.reason_id &&
                        reasons[form.reason_id - 1].description) ||
                    ''
                "
                @change="form.validate('reason_id')"
            >
                <option disabled selected value="">Reason</option>
                <option
                    v-for="reason in reasons"
                    :key="reason.id"
                    :value="reason.id"
                >
                    {{ reason.formatted_name }}
                </option>
            </FormSelect>

            <button
                class="no-animation btn min-h-full btn-sm"
                :class="{ 'opacity-25': form.processing }"
                :disabled="form.processing"
                @click="form.hasErrors && $event.preventDefault()"
            >
                Create
            </button>
        </form>

        <table
            v-if="mutes.data.length !== 0"
            class="table mt-2 table-fixed rounded-md bg-base-200"
        >
            <tbody>
                <tr
                    v-for="(mute, key) in mutes.data"
                    :key="mute.id"
                    class="border-base-100 [&:not(:first-child)]:!border-t-4 [&:not(:last-child)]:!border-b-4"
                >
                    <td
                        class="w-0"
                        :title="
                            (mute.relations.characters.length !== 0 &&
                                mute.relations.characters
                                    .map((e) => e.name)
                                    .join(', ')
                                    .toString()) ||
                            undefined
                        "
                    >
                        <FontAwesomeLayers class="indicator">
                            <FontAwesomeIcon :icon="faAddressCard" size="lg" />
                            <FontAwesomeLayers
                                v-if="mute.characters_count"
                                class="indicator-item rounded-full indicator-end indicator-bottom"
                            >
                                <FontAwesomeIcon
                                    class="text-base-200"
                                    :icon="faCircle"
                                    size="lg"
                                />
                                <FontAwesomeLayersText
                                    class="right-0.5 font-bold text-warning select-none"
                                    transform="shrink-4"
                                    :value="mute.characters_count"
                                />
                            </FontAwesomeLayers>
                        </FontAwesomeLayers>
                    </td>

                    <td class="break-all tabular-nums">
                        {{ mute.id64 }}
                    </td>

                    <td class="relative text-right">
                        <span class="mr-10">{{
                            reasons[mute.reason_id - 1].formatted_name
                        }}</span>

                        <form @submit.prevent="destroy(mute)">
                            <button
                                class="btn absolute top-1/2 right-4 size-7 -translate-y-1/2 border-none !p-0 text-error/60 btn-sm hover:!bg-error/20 hover:!text-error"
                                title="Remove"
                                aria-label="Remove"
                            >
                                <FontAwesomeIcon :icon="faCircleXmark" />
                            </button>
                        </form>
                    </td>
                </tr>
            </tbody>
        </table>
    </UserSettings>
</template>
