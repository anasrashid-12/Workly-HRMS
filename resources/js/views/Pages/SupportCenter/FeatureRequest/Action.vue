<template>
    <PageHeader :title="$trans(route.meta.trans, {
        attribute: $trans(route.meta.label),
    })
        " :navs="[
            { label: $trans('supportCenter.support'), path: 'FeatureRequest' },
            {
                label: $trans('supportCenter.feature.feature_request'),
                path: 'FeatureRequestList',
            },
        ]">
        <PageHeaderAction name="FeatureRequest" :title="$trans('supportCenter.feature.feature_request')"
            :actions="['list']" />
    </PageHeader>

    <ParentTransition appear :visibility="true">
        <FeatureRequestReplayForm></FeatureRequestReplayForm>
    </ParentTransition>
</template>

<script>
export default {
    name: 'FeatureRequestAction',
}
</script>

<script setup>
import { useRoute } from 'vue-router'
import FeatureRequestReplayForm from './Form.vue'

const route = useRoute()
</script>
