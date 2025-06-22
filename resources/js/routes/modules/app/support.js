export default [
    {
        path: "support",
        name: "Support",
        meta: {
            isNotNav: true,
            label: "general.support",
            icon: "fas fa-headset",
            hideChildren: true,
            superAdmin: true,
            keySearch: true,
        },
        component: () => import("@views/Pages/Support/Index.vue"),
    },
]
