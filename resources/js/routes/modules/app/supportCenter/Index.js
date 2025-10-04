import featureRequest from './featureRequest'

export default [
  {
    path: 'support',
    name: 'SupportCenter',
    redirect: { name: 'FeatureRequest' },
    meta: {
      moduleName: 'support_center',
      label: 'supportCenter.support_center',
      icon: 'fa-solid fa-circle-info',
      permissions: ['feature-request:read'],
    },
    component: {
      template: '<router-view></router-view>',
    },
    children: [...featureRequest],
  },
]
