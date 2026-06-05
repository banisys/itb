<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">
              <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="inline field row no-gutters">
                  <label class="col-4">عنوان:</label>
                  <span class="col-8 en">{{ rowData.title }}</span>
                </div>
              </div>
              <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="inline field row no-gutters">
                  <label class="col-4">موضوع:</label>
                  <span class="col-8 en">{{ rowData.label }}</span>
                </div>
              </div>
              <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="inline field row no-gutters">
                  <label class="col-4">واحد:</label>
                  <span class="col-8 en">{{ units[rowData.unit] }}</span>
                </div>
              </div>
              <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="inline field row no-gutters">
                  <label class="col-4">نوع تنظیمات:</label>
                  <span class="col-8 en">{{ types[rowData.type] }}</span>
                </div>
              </div>
              <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="inline field row no-gutters">
                  <label class="col-4">Model:</label>
                  <span class="col-8 en">{{ rowData.model }}</span>
                </div>
              </div>
              <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="inline field row no-gutters">
                  <label class="col-4">مقدار:</label>
                  <span class="col-8 en">{{ rowData.value }}</span>
                </div>
              </div>
            </div>
        </div>
    </div>
</template>

<script>

    export default {
        data: function () {
            return {
              units: {
                't': 'فنی',
                's': 'فروش',
                'f': 'مالی'
              },
              types: {
                'a': 'آرایه',
                's': 'رشته'
              }
            };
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
    }
</script>
