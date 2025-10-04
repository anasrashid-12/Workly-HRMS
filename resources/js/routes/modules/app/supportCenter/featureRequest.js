export default [
  {
    path: 'feature-requests',
    name: 'FeatureRequest',
    redirect: { name: 'FeatureRequestList' },
    meta: {
      hideChildren: true,
      keySearch: true,
      icon: 'fa-solid fa-code-pull-request',
      label: 'supportCenter.feature.feature_request',
      permissions: ['feature-request:read'],
    },
    component: {
      template: '<router-view></router-view>',
    },
    children: [
      {
        path: '',
        name: 'FeatureRequestList',
        meta: {
          trans: 'global.list',
          label: 'supportCenter.feature.feature_requests',
        },
        component: () => import('@views/Pages/SupportCenter/FeatureRequest/Index.vue'),
      },

      {
        path: ':uuid',
        name: 'FeatureRequestShow',
        meta: {
          trans: 'global.detail',
          label: 'supportCenter.feature.feature_request',
        },
        component: () => import('@views/Pages/SupportCenter/FeatureRequest/Show.vue'),
      },
      {
        path: ':uuid/add-reply',
        name: 'FeatureRequestAddReplay',
        meta: {
          type: 'replay',
          action: 'replayAdd',
          trans: 'global.add',
          label: 'supportCenter.feature.reply',
          permissions: ['feature-request:add-replay'],
        },
        component: () => import('@views/Pages/SupportCenter/FeatureRequest/Action.vue'),
      },
    ],
  },
]
