import { reactive } from "vue";
import cloneDeep from "lodash.clonedeep";
import { isEqual } from "@/helpers/isEqual";

export default function useSimpleForm(initData) {
    const data = initData;
    let defaults = typeof data === 'function' ? cloneDeep(data()) : cloneDeep(data);
    let transform = (data) => data;
    let hasFiles = (data) => {
        return (
            data instanceof File ||
            data instanceof Blob ||
            (data instanceof FileList && data.length > 0) ||
            (data instanceof FormData && Array.from(data.values()).some((value) => hasFiles(value))) ||
            (typeof data === 'object' && data !== null && Object.values(data).some((value) => hasFiles(value)))
        );
    };

    const form = reactive({
        ...cloneDeep(defaults),
        errors: {},
        hasErrors: false,
        processing: false,
        progress: null,
        wasSuccessful: false,

        get dirty() {
            return this.isDirty();
        },

        data() {
            return Object.keys(defaults).reduce((carry, key) => {
                carry[key] = this[key]
                return carry
            }, {});
        },

        transform(callback) {
            transform = callback;
            return this;
        },

        defaults(fieldOrFields, maybeValue) {
            if (typeof data === 'function') {
                throw new Error('You cannot call `defaults()` when using a function to define your form data.');
            }

            if (typeof fieldOrFields === 'undefined') {
                defaults = this.data();
            } else {
                defaults = Object.assign(
                    {},
                    cloneDeep(defaults),
                    typeof fieldOrFields === 'string' ? { [fieldOrFields]: maybeValue } : fieldOrFields,
                );
            }

            return this;
        },

        setData(newData, updateDefaults = false) {
            const resolvedData = typeof newData === 'function' ? cloneDeep(newData()) : cloneDeep(newData);

            // Update reactive form fields only
            Object.keys(resolvedData).forEach((key) => {
                if (key in this) {
                    this[key] = resolvedData[key];
                }
            });

            // Optionally replace defaults entirely
            if (updateDefaults) {
                defaults = cloneDeep(resolvedData);
            }

            // Reset meta state
            this.clearErrors();
            this.wasSuccessful = false;
            this.processing = false;

            return this;
        },

        reset(...fields) {
            const resolvedData = typeof data === 'function' ? cloneDeep(data()) : cloneDeep(defaults);
            const clonedData = cloneDeep(defaults);

            if (fields.length === 0) {
                defaults = clonedData;
                Object.assign(this, resolvedData);
            } else {
                Object.keys(resolvedData)
                    .filter((key) => fields.includes(key))
                    .forEach((key) => {
                        defaults[key] = clonedData[key];
                        this[key] = resolvedData[key];
                    });
            }

            return this;
        },

        hasError() {
            return this.hasErrors;
        },

        setError(fieldOrFields, maybeValue) {
            Object.assign(this.errors, typeof fieldOrFields === 'string' ? { [fieldOrFields]: maybeValue } : fieldOrFields);

            this.hasErrors = Object.keys(this.errors).length > 0;

            return this;
        },

        clearErrors(...fields) {
            this.errors = Object.keys(this.errors).reduce(
                (carry, field) => ({
                    ...carry,
                    ...(fields.length > 0 && !fields.includes(field) ? { [field]: this.errors[field] } : {}),
                }),
                {},
            );

            this.hasErrors = Object.keys(this.errors).length > 0;

            return this;
        },

        isDirty() {
            const current = this.data();
            return !isEqual(current, defaults);
        },

        async submit(method, url, options = {}) {
            const data = transform(this.data());

            if (hasFiles(data)) {
                options.headers = {
                    'Content-Type': 'multipart/form-data'
                }
            }

            this.wasSuccessful = false;
            this.processing = true;

            try {
                const response = await axios({ method, url, data, ...options });
                this.wasSuccessful = true;
                this.processing = false;
                this.clearErrors();

                return response;
            } catch (error) {
                this.processing = false;
                this.wasSuccessful = false;

                if (error.response?.status == 422) {
                    this.clearErrors().setError(error.response.data.errors);
                } else if (error.response?.message) {
                    ToastError(error.response.message);
                } else {
                    throw error;
                }
            }
        },
        async get(url, options) {
            return await this.submit('get', url, options);
        },
        async post(url, options) {
            return await this.submit('post', url, options);
        },
        async put(url, options) {
            return await this.submit('put', url, options);
        },
        async patch(url, options) {
            return await this.submit('patch', url, options);
        },
        async delete(url, options) {
            return await this.submit('delete', url, options);
        },
    });

    return form;
}