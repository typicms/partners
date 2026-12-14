<x-core::layouts.admin :title="__('Partners')">
    <item-list
        url-base="/api/partners"
        fields="id,image_id,position,status,title"
        table="partners"
        title="partners"
        include="image"
        :exportable="true"
        :searchable="['title']"
        :sorting="['position']"
        :draggable="$can('update partners')"
    >
        <template #top-buttons v-if="$can('create partners')">
            <x-core::create-button :url="route('admin::create-partner')" :label="__('Create partner')" />
        </template>

        <template #columns="{ sortArray }">
            <item-list-column-header
                name="checkbox"
                v-if="$can('update partners')||$can('delete partners')"
            ></item-list-column-header>
            <item-list-column-header
                name="position"
                sortable
                :sort-array="sortArray"
                :label="$t('Order')"
            ></item-list-column-header>
            <item-list-column-header
                name="status_translated"
                sortable
                :sort-array="sortArray"
                :label="$t('Status')"
            ></item-list-column-header>
            <item-list-column-header name="image" :label="$t('Image')"></item-list-column-header>
            <item-list-column-header
                name="title_translated"
                sortable
                :sort-array="sortArray"
                :label="$t('Title')"
            ></item-list-column-header>
        </template>

        <template #table-row="{ model, checkedModels, loading }">
            <td class="checkbox" v-if="$can('update partners')||$can('delete partners')">
                <item-list-checkbox
                    :model="model"
                    :checked-models-prop="checkedModels"
                    :loading="loading"
                ></item-list-checkbox>
            </td>
            <td class="drag-handle" v-if="$can('update partners')">
                <i class="icon-grip-vertical"></i>
            </td>
            <td>
                <item-list-status-button :model="model"></item-list-status-button>
            </td>
            <td><img v-if="model.image_id" :src="model.thumb" alt="" height="27" /></td>
            <td>
                <item-list-edit-link
                    :url="'/admin/partners/' + model.id + '/edit'"
                    :enabled="$can('update partners')"
                    :label="model.title_translated"
                ></item-list-edit-link>
            </td>
        </template>
    </item-list>
</x-core::layouts.admin>
