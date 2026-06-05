<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
          <div class="row">
            <template v-if="permanent_causes.length">
              <div class="col-12">
                <div class="inline field row no-gutters">
                  <label class="col-2">علل رد دائم: </label>
                  <div class="col-10 text-white">
                      <div v-for="permanent_cause in permanent_causes" class="col-12">
                        <span>{{permanent_cause.text}}</span>
                      </div>
                  </div>
                </div>
              </div>
            </template>
            <template v-if="temporary_causes.length">
              <div class="col-12">
                <div class="inline field row no-gutters">
                  <label class="col-2">علل رد موقت: </label>
                  <div class="col-10 text-white">
                    <div v-for="temporary_cause in temporary_causes" class="col-12">
                      <span>{{temporary_cause.text}}</span>
                    </div>
                  </div>
                </div>
              </div>
            </template>
            <div v-if="rowData.logs.length" class="col-sm-12 col-xs-12 table-responsive">
              <label class="col-12">تاریخچه:</label>
              <table  class="table table-bordered text-center table-striped">
                <thead style="background: rgb(180, 230, 191);">
                <tr>
                  <td style="width: 25%">تاریخ</td>
                  <td style="width: 10%">کاربر</td>
                  <td style="width: 15%">نوع عملیات</td>
                  <td style="width: 55%">تغییرات</td>
                </tr>
                </thead>
                <tbody class="num-fa bg-white">
                  <tr v-for="(log,logIndex) in rowData.logs" :key="logIndex">
                    <td style="width: 25%" dir="ltr">{{log.created_at}}</td>
                    <td style="width: 10%">{{log.user ? log.user.name : 'BOT'}}</td>
                    <td style="width: 15%">{{log.event}}</td>
                    <td style="width: 50%">{{log.old_data + ' => ' + log.new_data}}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'sb-product-detail-row',
    data() {
      return {
        permanent_causes : [],
        temporary_causes : []
      }
    },
    props: {
        rowData: {
            type: Object,
            required: true
        },
        rowIndex: {
            type: Number
        }
    },
  mounted() {
      this.permanent_causes = this.rowData.sb_reject_causes.filter(p => p.type === 'p');
      this.temporary_causes = this.rowData.sb_reject_causes.filter(p => p.type === 't');
  },
}
</script>
