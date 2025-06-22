<template>
    <div class="relative notification-dropdown">
        <!-- Bell Icon with Badge -->
        <button
            @click="toggleNotifications"
            class="relative text-gray-600 hover:text-gray-800 focus:outline-none"
        >
            <i class="far fa-bell text-lg text-white"></i>
            <span
                v-if="unreadCount > 0"
                class="absolute -top-1 -right-3 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center"
            >
                {{ unreadCount }}
            </span>
        </button>

        <!-- Notifications Dropdown -->
        <div
            v-if="isOpen"
            class="z-50 md:absolute md:right-0 md:mt-2 md:w-80 md:rounded-lg md:top-auto md:left-auto md:h-auto fixed left-0 top-20 w-full h-[calc(100vh-4rem)] rounded-none bg-white shadow-lg border border-gray-200 dark:border-gray-700 flex flex-col transition-all"
        >
            <!-- Header -->
            <div
                class="px-4 py-2 border-b border-gray-200 dark:border-gray-700 flex-shrink-0 bg-white dark:bg-dark-body"
            >
                <div class="flex items-center justify-between w-full">
                    <h3
                        class="text-lg font-semibold text-gray-800 dark:text-gray-300"
                    >
                        {{ $trans("notification.notifications") }}
                    </h3>
                    <span
                        @click="viewAllNotifications"
                        v-if="
                            notifications.data.length == 0 &&
                            route.name != 'Notification'
                        "
                        class="text-xs text-gray-500 dark:text-gray-400 cursor-pointer"
                    >
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </div>
            </div>

            <div v-if="notifications.data.length === 0">
                <div class="px-4 py-2 text-sm text-gray-700 dark:text-gray-400">
                    {{ $trans("notification.no_notification_found") }}
                </div>
            </div>

            <!-- Notifications List -->
            <div
                class="flex-1 bg-white dark:bg-dark-body max-h-96 scroller-thin-y scroller-hidden"
            >
                <div
                    v-for="notification in notifications.data"
                    :key="notification.uuid"
                    class="p-4 hover:bg-gray-100 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700 cursor-pointer"
                    :class="{
                        'bg-blue-50 dark:bg-dark-header': !notification.isRead,
                    }"
                    @click="handleNotificationClick(notification)"
                >
                    <div class="flex items-start space-x-3">
                        <img
                            :src="notification.sender?.avatar"
                            :alt="notification.sender?.name"
                            class="w-10 h-10 rounded-full"
                        />
                        <div class="flex-1">
                            <p class="text-sm text-gray-800 dark:text-gray-300">
                                {{ notification.content }}
                            </p>
                            <div
                                class="flex items-center align-middle justify-between space-x-2 mt-1"
                            >
                                <span
                                    class="text-xs text-gray-500 dark:text-gray-400"
                                >
                                    {{ getTimeAgo(notification.createdAt.at) }}
                                </span>
                                <span class="text-xs">{{
                                    notification.sender?.name
                                }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View All Button -->
            <div
                v-if="notifications.data.length > 0"
                class="p-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-dark-body flex-shrink-0"
            >
                <button
                    @click="viewAllNotifications"
                    class="w-full py-2 px-4 bg-gray-200 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md text-sm font-medium transition-colors"
                >
                    {{
                        $trans("global.view_all", {
                            attribute: $trans("notification.notifications"),
                        })
                    }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onUnmounted } from "vue"
import { useRoute, useRouter } from "vue-router"
import { useStore } from "vuex"
import { useTimeAgo } from "@vueuse/core"

const route = useRoute()
const router = useRouter()
const store = useStore()

// State
const isOpen = ref(false)
// const notifications = reactive({
//     data: [],
//     meta: {},
// })

const state = reactive({
    isLoading: false,
    unreadCount: 0,
})

const unreadCount = computed(() => {
    return store.getters["notification/unreadCount"]
})

const notifications = computed(() => {
    return store.getters["notification/notifications"]
})

const getNotifications = async () => {
    if (state.isLoading) return

    state.isLoading = true

    await store
        .dispatch("notification/list", {
            params: {
                lastest: true,
            },
        })
        .then((response) => {
            // Object.assign(notifications, response)
            // state.unreadCount = response.meta?.unreadCount || 0
        })
        .catch((error) => {
            console.error("Error loading notifications:", error)
        })
        .finally(() => {
            state.isLoading = false
        })
}

// Methods
const toggleNotifications = () => {
    isOpen.value = !isOpen.value
}

const viewAllNotifications = () => {
    isOpen.value = false
    router.push({ name: "Notification" })
}

// Close dropdown when clicking outside
const handleClickOutside = (event) => {
    const notificationDropdown = document.querySelector(
        ".notification-dropdown"
    )
    if (notificationDropdown && !notificationDropdown.contains(event.target)) {
        isOpen.value = false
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
    isOpen.value = false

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

// Add click outside listener
onMounted(() => {
    getNotifications()
    document.addEventListener("click", handleClickOutside)
})

// Clean up listener
onUnmounted(() => {
    document.removeEventListener("click", handleClickOutside)
})
</script>
