import template from './swag-basic-example-details.html.twig';

const { Component, Mixin } = Shopware;
const Criteria = Shopware.Data.Criteria;

Shopware.Component.register('swag-basic-example-details', {
    template: template,

    inject: ['repositoryFactory'],

    mixins: [Mixin.getByName('notification')],

    metaInfo() {
        return {
            title: this.$createTitle()
        };
    },

    data() {
        return {
            myObject: null,
            isLoading: true,
        };
    },

    computed: {
        repository() {
            return this.repositoryFactory.create('mpx_inspiration_data');
        },

    },

    created() {
        this.createdComponent();
    },

    methods: {
        async createdComponent() {
            this.isLoading = true;

            await Promise.all([
                this.getObject()
            ]);

            this.isLoading = false;
        },

        getObject() {
            this.myObject = this.repository.create(Shopware.Context.api);
            this.isLoading = false;
        },

        onSave() {
            console.log("TestString");
            console.log(this.myObject);

            this.isLoading = true;
            this.repository.save(this.myObject,Shopware.Context.api).then(()=> {
                this.getObject();
                this.isLoading=false;
                this.createNotificationSuccess({
                    title: this.$tc('MyPlugin.notification.success'),
                    message: this.$tc('MyPlugin.notification.success')
                });

            }).catch((exception)=>{
                this.isLoading=false;
                this.createNotificationError({
                    title: this.$tc('MyPlugin.notification.failure'),
                    message: this.$tc('MyPlugin.notification.failure')
                });
            });

        },

        onCancel() {
            this.$router.push({ name: 'mrpix.inspirationPrototype.store.list' });
        },

    }
});