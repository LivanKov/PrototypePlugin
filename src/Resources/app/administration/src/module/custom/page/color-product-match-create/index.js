const { Component } = Shopware;

Component.extend('color-product-match-create', 'color-product-match-detail', {
    methods: {
        getBundle() {
            this.match = this.repository.create(Shopware.Context.api);
        },

        onClickSave() {
            console.log(this.match);
            this.repository
                .save(this.match, Shopware.Context.api)
                .then(() => {
                    this.$router.push({ name: 'prototype.color.detail', params: { id: this.match.id } });
                }).catch((exception) => {

                this.createNotificationError({
                    title: this.$tc('MyPluginExample.alert.failure'),
                    message: exception
                });
            });
        }
    }
});