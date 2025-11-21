import js from '@eslint/js'
import pluginVue from 'eslint-plugin-vue'

export default [
  js.configs.recommended,
  ...pluginVue.configs['flat/recommended'],
  {
    files: ['**/*.{js,vue}'],
    languageOptions: {
      ecmaVersion: 2022,
      sourceType: 'module',
      globals: {
        console: 'readonly',
        window: 'readonly',
        document: 'readonly',
        process: 'readonly',
        global: 'readonly',
        Buffer: 'readonly',
        __dirname: 'readonly',
        __filename: 'readonly',
        module: 'readonly',
        require: 'readonly',
        exports: 'readonly',
      }
    },
    rules: {
      // Core ESLint rules
      'no-undef': 'error',
      'no-unused-vars': ['warn', {
        argsIgnorePattern: '^_',
        varsIgnorePattern: '^_'
      }],
      'no-console': 'warn',
      'no-debugger': 'error',

      // Vue-specific rules
      'vue/multi-word-component-names': 'off',
      'vue/no-unused-vars': 'warn',
      'vue/no-undef-components': ['error', {
        ignorePatterns: [
          // Global components from resources/js/components/index.js
          'GuestHeader',
          'PageHeader',
          'PageHeaderAction',
          'ProfileDropdown',
          'AppNavigation',
          'MobileSidebar',
          'FooterCredit',
          'ConfigPage',
          'ConfigSidebar',
          'ModuleConfig',
          'ModuleConfigSidebar',
          'FormActionButton',
          'ShowButton',
          'CardHeader',
          'ErrorPage',
          'ReLogin',
          'KeySearch',
          'NotificationList',
          'ParentTransition',
          'ChildTransition',
          'MenuParentTransition',
          'CustomField',
          'AddressInput',

          // Global components from resources/js/core/index.js (auto-registered from @core/components/**)
          'Base*', // All components starting with 'Base'
          'Form*', // All components starting with 'Form'
          'Table*', // All components starting with 'Table'
          'Image*', // All components starting with 'Image'
          'Notification*', // All components starting with 'Notification'

          // Manually registered global components from core/index.js
          'VMenu',
          'VDropdown',
          'flat-pickr',
          'CheckCircleIcon',
          'ExclamationCircleIcon',
          'XCircleIcon',
          'InformationCircleIcon',
          'XMarkIcon',
          'EllipsisVerticalIcon'
        ]
      }],
      'vue/require-default-prop': 'off',
      'vue/require-prop-types': 'off',

      // Allow flexible attribute formatting
      'vue/max-attributes-per-line': 'off',
      'vue/first-attribute-linebreak': 'off',
      'vue/html-closing-bracket-newline': 'off',
      'vue/html-self-closing': 'off',
      'vue/html-indent': 'off',
      'vue/attributes-order': 'off',
    }
  }
]
