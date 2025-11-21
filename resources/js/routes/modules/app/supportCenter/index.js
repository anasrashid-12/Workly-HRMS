import featureRequest from './featureRequest'
import contactSupport from './contactSupport'

export default [
  {
    path: 'support',
    name: 'SupportCenter',
    redirect: { name: 'FeatureRequest' },
    meta: {
      moduleName: 'supportCenter',
      label: 'supportCenter.support_center',
      icon: 'fa-solid fa-circle-info',
      permissions: ['feature-request:read','contact-support:read'],
    },
    component: {
      template: '<router-view></router-view>',
    },
    children: [...featureRequest,...contactSupport],
  },
]