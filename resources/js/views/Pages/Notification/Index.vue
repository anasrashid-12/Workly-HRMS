<template>
    <div class="max-w-3xl mx-auto px-4 py-8 text-sm">
        <div class="bg-white dark:bg-dark-header rounded-lg shadow-md">
            <!-- Header Section -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div>
                            <img :src="avatar" class="w-12 h-12 rounded-full" />
                        </div>
                        <div class="dark:text-gray-300">
                            {{
                                $trans("general.greeting_message", {
                                    name: user,
                                })
                            }}
                            <h3 class="text-xl font-semibold">
                                {{ moment().format("dddd Do, MMMM YYYY") }}
                            </h3>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 dark:text-gray-300">
                        <BaseButton
                            design="white"
                            size="xs"
                            @click="markAllAsRead"
                        >
                            <i class="fas fa-check-double mr-1"></i>
                            {{
                                $trans("global.mark_all", {
                                    attribute: $trans("notification.as_read"),
                                })
                            }}</BaseButton
                        >
                        <BaseButton
                            size="xs"
                            @click="router.push({ name: 'Dashboard' })"
                            >{{ $trans("dashboard.dashboard") }}</BaseButton
                        >
                        <!-- <span
                            class="cursor-pointer"
                            @click="router.push({ name: 'Config' })"
                        >
                            <i class="fas fa-cog"></i>
                        </span> -->
                    </div>
                </div>
            </div>

            <!-- Notifications List Section -->
            <div @scroll="handleScroll">
                <BaseLoader v-if="state.isLoading">
                    <div class="flex justify-center items-center p-6">
                        <span
                            class="text-center text-xs border border-gray-300 dark:border-gray-600 rounded-full px-4 py-2 cursor-pointer"
                        >
                            {{ $trans("general.loading") }}
                        </span>
                    </div>
                </BaseLoader>

                <div
                    v-for="(notification, index) in notifications.data"
                    :key="notification.uuid"
                    :class="{
                        'bg-gray-100 dark:bg-gray-800': !notification.isRead,
                    }"
                    @click=""
                >
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div
                                class="flex items-center mb-4 cursor-pointer"
                                @click=""
                            >
                                <img
                                    v-if="notification.sender?.avatar"
                                    class="w-10 h-10 rounded-full"
                                    :src="notification.sender?.avatar"
                                    alt="User avatar"
                                />
                                <div class="ml-3 dark:text-gray-300">
                                    <h3 class="font-semibold">
                                        {{ notification.sender?.name }}
                                    </h3>
                                    <p
                                        class="text-xs text-gray-500 dark:text-gray-400"
                                    >
                                        <span
                                            v-tooltip="
                                                notification.createdAt.formatted
                                            "
                                        >
                                            {{
                                                getTimeAgo(
                                                    notification.createdAt.at
                                                )
                                            }}
                                        </span>
                                        <span
                                            class="block mt-1"
                                            v-if="notification.readAt.value"
                                        >
                                            <i
                                                class="fas fa-check-double text-success"
                                            ></i>
                                            {{ notification.readAt.formatted }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="w-full cursor-pointer"
                            @click="handleNotificationClick(notification)"
                        >
                            <div class="text-gray-600 dark:text-gray-300">
                                {{ notification.subject }}
                            </div>
                            <div
                                class="text-sm text-gray-500 dark:text-gray-400"
                            >
                                {{ notification.content }}
                            </div>
                        </div>
                    </div>
                    <div
                        v-if="index < notifications.data.length - 1"
                        class="border-b border-gray-200 dark:border-gray-700"
                    ></div>
                </div>

                <div v-if="notifications.data.length === 0">
                    <div class="px-4 py-2">
                        <BaseAlert size="xs" design="info">
                            {{ $trans("notification.no_notification_found") }}
                        </BaseAlert>
                    </div>
                </div>

                <div
                    v-if="state.nextCursor && !state.isLoading"
                    class="text-center py-4"
                >
                    <span
                        class="text-xs border border-gray-300 dark:border-gray-600 dark:text-gray-400 rounded-full px-4 py-2 cursor-pointer"
                        @click="getNotifications(state.nextCursor)"
                    >
                        <i
                            class="fas fa-spinner mr-2"
                            :class="{ 'animate-spin': state.isLoading }"
                        ></i>
                        {{ $trans("general.show_more") }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, inject, onMounted } from "vue"
import { useRouter } from "vue-router"
import { useStore } from "vuex"
import { useTimeAgo } from "@vueuse/core"
import { getAuthUser } from "@core/helpers/action"
import { confirmAction } from "@core/helpers/alert"

const router = useRouter()
const store = useStore()

const moment = inject("moment")

const user = getAuthUser("profile.name")
const avatar = getAuthUser("avatar")

const notifications = reactive({
    data: [],
    meta: {},
})

const state = reactive({
    isLoading: false,
    nextCursor: null,
})

const getNotifications = async (cursor) => {
    if (state.isLoading) return

    state.isLoading = true

    await store
        .dispatch("notification/list", {
            params: {
                cursor: cursor,
            },
        })
        .then((response) => {
            if (cursor) {
                notifications.data = [...notifications.data, ...response.data]
            } else {
                Object.assign(notifications, response)
            }
            state.nextCursor = response.meta.nextCursor
        })
        .catch((error) => {
            console.error("Error loading notifications:", error)
        })
        .finally(() => {
            state.isLoading = false
        })
}

const handleScroll = (event) => {
    const { scrollTop, scrollHeight, clientHeight } = event.target
    if (
        scrollHeight - scrollTop - clientHeight < 50 &&
        state.nextCursor &&
        !state.isLoading
    ) {
        getNotifications(state.nextCursor)
    }
}

const getTimeAgo = (dateTime) => {
    return useTimeAgo(new Date(dateTime.replace(" ", "T")))
}

const navigateTo = (notification) => {
    if (notification.link.isClickable && notification.link.route) {
        router.push(notification.link.route)
    }
}

const handleNotificationClick = async (notification) => {
    if (notification.isRead) {
        navigateTo(notification)
        return
    }

    await store
        .dispatch("notification/markAsRead", {
            uuid: notification.uuid,
        })
        .then(() => {
            notification.isRead = true
            state.unreadCount =
                state.unreadCount > 0 ? state.unreadCount - 1 : 0

            navigateTo(notification)
        })
        .catch((error) => {
            console.error("Error marking notification as read:", error)
        })
}

const markAllAsRead = async () => {
    if (!(await confirmAction())) {
        return
    }

    await store
        .dispatch("notification/markAllAsRead")
        .then(() => {
            getNotifications()
        })
        .catch((error) => {
            console.error("Error marking all notifications as read:", error)
        })
}

onMounted(() => {
    getNotifications()
})
</script>
