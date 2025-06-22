export default [
    {
        path: "dashboard",
        name: "Dashboard",
        meta: {
            noPadding: true,
            label: "dashboard.dashboard",
            icon: "fas fa-home",
        },
        component: () => import("@views/Pages/Dashboard/Index.vue"),
    },
    {
        path: "notifications",
        name: "Notification",
        meta: {
            isNotNav: true,
            noPadding: true,
            label: "notification.notifications",
            icon: "fas fa-bell",
            keySearch: true,
        },
        component: () => import("@views/Pages/Notification/Index.vue"),
    },
]
