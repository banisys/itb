<template>
	<div class="col-md-3 mb-5">

		<div class="modal"
			id="uploadModal"
			tabindex="-1"
			role="dialog"
			aria-labelledby="uploadModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-xl" role="document">
				<div class="modal-content overflow-auto">
					<div class="modal-header">
						<h5 class="modal-title" id="uploadModalLabel">بارگذاری تصویر آگهی</h5>
					</div>
					<div class="modal-body mx-auto">
                        <vue-cropper
                            class="cropper"
                            v-if="selected"
                            ref="cropper"
                            alt="تصویر آگهی"
                            :autoCrop="true"
                            :autoCropArea="1"
                            :zoomable="false"
                            :zoomOnTouch="false"
                            :zoomOnWheel="false"
                            :movable="false"
                            @ready=""
                            @cropstart="$root.cropstart(that)"
                            @cropend="$root.cropend(that)">
                        </vue-cropper>

				        <img class="mb-3" v-if="selected === false" src="/images/placeholder.png" width="200" height="200">

				        <div class="w-100 text-center mb-3">
					        <button
					        	v-if="selected"
					        	class="btn btn-info"
					        	@click.prevent="$root.rotate(90, that)">
					        	<i class="fa fa-rotate-right"></i>
                                چرخش به راست
					        </button>

					        <label class="btn btn-primary mb-0">
					        	<i class="fa fa-plus"></i>
					        	انتخاب تصویر
					        	<input class="d-none" type="file" @change="previewImage">
					        </label>

					        <button
					         	v-if="selected"
					        	class="btn btn-info"
					        	@click.prevent="$root.rotate(-90, that)">
                                چرخش به چپ
                                <i class="fa fa-rotate-left"></i>
					        </button>
				        </div>
					</div>
					<div class="modal-footer" dir="rtl">
                        <button type="button" class="btn btn-primary" @click.prevent="upload()">بارگذاری کن!</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">ببند!</button>
					</div>
				</div>
			</div>
		</div>

		<div class="card document-card">
			<div class="document-card-header" v-html="label"></div>

			<div class="p-3">
				<div class="mt-0 mb-3 document-card-image">
					<div v-if="loader === true" class="image-loading spinner-border text-danger" role="status">
						<span class="sr-only">در حال بارگذاری...</span>
					</div>
					<template v-else>
						<template v-if="imageCount === 4">
							<img class="multiple-image" :src="hereImage[0]">
							<img class="multiple-image" :src="hereImage[1]">
							<img class="multiple-image" :src="hereImage[2]">
							<img class="multiple-image" :src="hereImage[3]">
						</template>
						<img v-else :src="hereImage[0]" class="w-100 h-100">
					</template>
				</div>

				<button type="button" class="btn btn-danger" @click="remove(hereImageId[0])">حذف کن!</button>
				<input
					type="hidden"
					name="deleted_images[]"
					v-for="deletedImage in deletedImages"
					:value="deletedImage">
				<input
					v-if="hereImageIndex.length || tempImageUploaded"
					type="hidden"
					name="temp_image_uploaded"
					value="true">

				<button
					v-if="hereConfirmationStatus[0] === ''"
					class="btn btn-success w-100 mb-2"
					type="button"
					data-toggle="modal"
					data-target="#uploadModal">
					بارگذاری <i class="fa fa-upload"></i>
				</button>
				<label v-else-if="isPending(hereConfirmationStatus) === true" class="badge badge-warning w-100 to-be-confirmed">
					در دست بررسی
				</label>
				<label v-else-if="isApproved(hereConfirmationStatus) === true" class="badge badge-success w-100 to-be-confirmed text-white">
					<!-- TODO: change the it icon to what Shahsavand gives -->
					تائید شد <i class="it it-warranty"></i>
				</label>
				<button
					v-else
					class="btn btn-success w-100 mb-2"
					type="button"
					data-toggle="modal"
					data-target="#uploadModal">
					بارگذاری مجدد <i class="fa fa-upload"></i>
				</button>

				<slot name="attentions"></slot>
			</div>
		</div>
	</div>
</template>

<script>
    import VueCropper from 'vue-cropperjs';
    import 'cropperjs/dist/cropper.css';

	export default {
		props: [
			'image', 'label', 'image-count', 'request-to',
			'delete-route', 'user-id', 'for-edit', 'temp-image-uploaded',
		],
        components: {VueCropper},
		data() {
			return {
			    that: this,
				hereImage: [
					'/images/placeholder.png', '/images/placeholder.png',
					'/images/placeholder.png', '/images/placeholder.png',
				],
                src: '#',
				selected: false,
				loader: false,
				hereImageId: [],
				hereImageIndex: [],
				hereConfirmationStatus: [''],
				deletedImages: [],
                cropping: false,
			}
		},
		methods: {
	        upload() {
	        	let thisPreview = this;
	        	if(thisPreview.$refs.cropper !== undefined) {
		        	this.$swal({
						icon: 'question',
						title: 'توجه!',
						text: 'پس از بارگذاری تصویر، تا زمانیکه در حالت «در دست بررسی» است نمیتوان آن را تغییر داد. آیا اطمینان دارید؟',
						showCancelButton: true,
						cancelButtonText: 'خیر',
						confirmButtonColor: '#3085d6',
						confirmButtonText: 'بله'
					}).then((result) => {
						if(result.value) {
				        	thisPreview.loader = true;
                            $('#uploadModal').modal('hide');

                            let userId = null;
                            if(thisPreview.$root.$refs['ads_user_id'] !== undefined) {
                                userId = thisPreview.$root.$refs['ads_user_id'].value;
                            }

                            let output = thisPreview.$refs.cropper.getCroppedCanvas().toDataURL();
                            axios.post(this.requestTo, {image: output, user_id: userId})
                                .then(function (response) {
                                    thisPreview.$set(thisPreview.hereImage, 0, output);
                                    thisPreview.$set(thisPreview.hereImageId, 0, response.data.imageId);
                                    thisPreview.$set(thisPreview.hereImageIndex, 0, response.data.imageId);
                                })
                                .catch(function (error) {
                                    if (error.response) {
                                        thisPreview.$root.fireError(error);
                                    }
                                    $('#uploadModal').modal('show');
                                })
                                .then(function(response) {
                                    thisPreview.loader = false;
                                });
						}
					});
				} else {
					alert('تصویری انتخاب نشده است!');
				}
	        },
	        remove(hereImageId) {
	        	let thisPreview = this;
	        	let requestTo = thisPreview.deleteRoute + '/' + hereImageId;

                requestTo += thisPreview.userId !== undefined ? '?user_id=' + thisPreview.userId + '&' : '?';

                if(thisPreview.forEdit && thisPreview.hereImageIndex.includes(hereImageId)) {
                    requestTo += 'delete_temp_image=true';
                } else {
                    thisPreview.$set(thisPreview.hereImage, 0, '/images/placeholder.png');
                    if(hereImageId !== undefined && !thisPreview.deletedImages.includes(hereImageId)) {
                        thisPreview.deletedImages.push(hereImageId);
                    } else {
                        return;
                    }
                }

                axios.delete(requestTo, {})
                    .then(function (response) {
                        thisPreview.$set(thisPreview.hereImage, 0, '/images/placeholder.png');
                    })
                    .catch(function (error) {
                        thisPreview.fireError(error);
                    });
	        },
			previewImage(event) {
                let thisPreview = this;
                let image = event.target;
                if(image.files && image.files[0]) {
                    thisPreview.selected = true;
                    let reader = new FileReader();
                    reader.onload = e => {
                        thisPreview.$refs.cropper.replace(e.target.result);
                    };

                    reader.readAsDataURL(image.files[0]);
                }
			},
            hideImage() {
                this.selected = false;
            },
			isPending(statuses) {
				if(this.type === 'agency') {
					let pendings = 0;

					for(let s = 0; s < 4; s++) {
						if(statuses[s] === '' || statuses[s] === undefined || statuses[s] === 'r') {
							return false;
						} else if(statuses[s] === 'p') {
							pendings++;
						}
					}

					if(pendings > 0) {
						return true;
					}

				} else {
					for(let s = 0; s <= 3; s++) {
						if(statuses[s] === 'p') {
							return true;
						}
					}
				}

				return false;
			},
			isApproved(statuses) {
				if(this.type === 'agency') {
					for(let s = 0; s < 4; s++) {
						if(statuses[s] === '' || statuses[s] === undefined || statuses[s] === 'r') {
							return false;
						}
					}

					return true;
				}

				return false;
			}
		},
		mounted() {
		    let self = this;
            $('#uploadModal').on('hidden.bs.modal', this.hideImage).on('hide.bs.modal', function () {
                if (self.cropping) return false;
            });

			if(this.image.length) {
				for(let i = 0; i < this.imageCount; i++) {
					if(this.image[i] !== undefined) {
						this.$set(this.hereImage, i, this.image[i]['image']);
						this.$set(this.hereImageId, i, this.image[i]['id']);
					} else {
						this.$set(this.hereImage, i, '/images/placeholder.png');
					}
				}
			} else {
				this.$set(this.hereImage, 0, '/images/placeholder.png');
			}
		}
	}
</script>

<style type="text/css" scoped>
	.font-size-10 {
		font-size: 10px;
	}
	.font-size-12 {
		font-size: 12px;
	}
	.font-size-13 {
		font-size: 13px;
	}
	.document-card {
		border-top-right-radius: 8px;
		border-top-left-radius: 8px;
		border-color: #a8a8a8;
	}
	.document-card-header {
		font-size: 13px;
		font-weight: bold;
		background-color: #515151;
		height: 40px;
		border-top-right-radius: 5px;
		border-top-left-radius: 5px;
		color: #fff;
		display: flex;
		align-items: center;
		justify-content: center;
	}
	.document-card-image {
		position: relative;
		border: 1px solid #bbb8b8;
		height: 200px;
		border-radius: 5px;
		display: flex;
		align-items: center;
		justify-content: center;
	}
	.document-card-image img {
		position: absolute;
		width: 100px;
		height: 98px;
		padding: 1px;
		border-radius: 5px;
	}
	.multiple-image {
		height: 97px;
	}
	.document-card-image .multiple-image:nth-of-type(1) {
		border-top-left-radius: 0 !important;
		border-bottom-left-radius: 0 !important;
		border-bottom-right-radius: 0 !important;
		top: 1px;
		right: 1px;
		padding-left: 0.5px;
	}
	.document-card-image .multiple-image:nth-of-type(2) {
		border-top-right-radius: 0 !important;
		border-bottom-left-radius: 0 !important;
		border-bottom-right-radius: 0 !important;
		top: 1px;
		left: 1px;
		padding-right: 0.5px;
	}
	.document-card-image .multiple-image:nth-of-type(3) {
		border-top-right-radius: 0 !important;
		border-top-left-radius: 0 !important;
		border-bottom-left-radius: 0 !important;
		bottom: 1px;
		right: 1px;
		padding-left: 0.5px;
	}
	.document-card-image .multiple-image:nth-of-type(4) {
		border-top-right-radius: 0 !important;
		border-top-left-radius: 0 !important;
		border-bottom-right-radius: 0 !important;
		bottom: 1px;
		left: 1px;
		padding-right: 0.5px;
	}
	.document-card-image .document-image-overlay {
		background: #0007;
		width: 100%;
		height: 100%;
		position: absolute;
		color: #fff;
		border-radius: 5px;
	}
	.document-card-image .document-image-overlay-small {
		width: 100px;
		height: 97px;
		text-align: center;
		font-size: 12px;
	}
	.document-card-image .document-image-overlay-small-1 {
		border-top-left-radius: 0 !important;
		border-bottom-left-radius: 0 !important;
		border-bottom-right-radius: 0 !important;
		top: 1px;
		right: 1px;
	}
	.document-card-image .document-image-overlay-small-2 {
		border-top-right-radius: 0 !important;
		border-bottom-left-radius: 0 !important;
		border-bottom-right-radius: 0 !important;
		top: 1px;
		left: 1px;
	}
	.document-card-image .document-image-overlay-small-3 {
		border-top-right-radius: 0 !important;
		border-top-left-radius: 0 !important;
		border-bottom-left-radius: 0 !important;
		bottom: 1px;
		right: 1px;
	}
	.document-card-image .document-image-overlay-small-4 {
		border-top-right-radius: 0 !important;
		border-top-left-radius: 0 !important;
		border-bottom-right-radius: 0 !important;
		bottom: 1px;
		left: 1px;
	}
	.document-card-image .document-image-overlay span {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
	}
	.document-card-attentions {
		font-size: 12px;
		color: #a8a8a8;
	}
	.croppie-container {
		overflow: hidden;
	}
	.to-be-confirmed {
		line-height: 2.07;
		color: #515151;
		font-size: 0.9rem;
		font-weight: 400;
	}
    .modal-footer button {
        margin: 0 !important;
    }
    .modal-footer button:nth-of-type(2) {
        margin-right: 5px !important;
    }
</style>
