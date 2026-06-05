<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">messageid</label>
                        <span class="col-8" v-if="rowData.response?.entries && rowData.response?.entries[0]">
                            {{ rowData.response?.entries[0].messageid }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">status</label>
                        <span class="col-8" v-if="rowData.response?.entries && rowData.response?.entries[0]">
                            {{ rowData.response?.entries[0].status }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">statustext</label>
                        <span class="col-8" v-if="rowData.response?.entries && rowData.response?.entries[0]">
                            {{ rowData.response?.entries[0].statustext }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">cost</label>
                        <span class="col-8" v-if="rowData.response?.entries && rowData.response?.entries[0]">
                            {{ rowData.response?.entries[0].cost }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">return_status</label>
                        <span class="col-8">
                            {{ rowData.response.return?.status }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">return_message</label>
                        <span class="col-8">
                            {{ rowData.response.return?.message }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        rowData: {
            type: Object,
            required: true
        },
        rowIndex: {
            type: Number
        }
    },
    data: () => ({



    }),
    mounted() {
        // let reponse = JSON.parse(rowData.response)

        // this.panelMessage = reponse.return.message
    }
}
</script>
