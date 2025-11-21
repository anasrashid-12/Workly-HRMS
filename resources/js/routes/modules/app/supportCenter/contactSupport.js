export default [
  {
    path: 'contacts',
    name: 'ContactSupport',
    redirect: { name: 'ContactSupportList' },
    meta: {
      hideChildren: true,
      keySearch: true,
      icon: 'fa-solid fa-truck-medical',
      label: 'supportCenter.contact.contact_support',
      permissions: ['contact-support:read'],
    },
    component: {
      template: '<router-view></router-view>',
    },
    children: [
      {
        path: '',
        name: 'ContactSupportList',
        meta: {
          trans: 'global.list',
          label: 'supportCenter.contact.contact_supports',
        },
        component: () => import('@views/Pages/SupportCenter/ContactSupport/Index.vue'),
      },
      {
        path: ':uuid',
        name: 'ContactSupportShow',
        meta: {
          trans: 'global.detail',
          label: 'supportCenter.contact.contact_support',
          permissions: ["contact-support:read"],
        },
        component: () => import('@views/Pages/SupportCenter/ContactSupport/Show.vue'),
      },
    ],
  },
]
