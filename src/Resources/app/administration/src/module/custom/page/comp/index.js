import template from './comp.html.twig'

const {Criteria} = Shopware.Data;
const {Component} = Shopware;

Component.register(
    'comp',
    {
        template,
        inject:[
          'repositoryFactory'
        ],

        data(){

        },

        metaInfo(){

        },

        computed:{

        },

        created(){
            this.repository = this.repositoryFactory.create('comp')
        },


    }

)