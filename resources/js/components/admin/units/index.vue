<template>
    <div class="p-3">
        <groups v-if="!currentUnitType"
                :user="user"
                @on-unit-type="(v) => {this.currentUnitType = v}"
        ></groups>
        <units
            v-else
            :user="user"
            :current-unit-type="currentUnitType"
            @on-close="currentUnitType = null"
        ></units>
    </div>
</template>

<script>
import units from "./components/units";
import groups from "./components/groups";

export default {
    name: 'units-management',
    components: {units, groups},
    data: function () {
        return {
            currentUnitType: null,
        };
    },
    props: {
        user: {
            type: Object,
            required: true
        },
    },
}
</script>
