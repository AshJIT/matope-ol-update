const toOptions = (records) => [{ value: "", label: "All" }, ...records.map((record) => ({ value: String(record.id), label: record.name }))];

const build = (fields, sorts, skip) => fields
    .filter((field) => field.key !== skip)
    .map((field) => ({ ...field, name: `filter[${field.key}]` }))
    .concat({ name: "sort", label: "Sort", options: [
        { value: "", label: "Oldest" },
        { value: "-id", label: "Newest" },
        { value: "name", label: "Name A–Z" },
        { value: "-name", label: "Name Z–A" },
        ...sorts,
    ] });

export const kinFilters = (options, skip = "") => build([
    { key: "colorist", label: "Colorist", options: toOptions(options.colorists) },
    { key: "species", label: "Species", options: toOptions(options.species) },
    { key: "gender", label: "Gender", options: toOptions(options.genders) },
], [
    { value: "-birthdate", label: "Youngest" },
    { value: "birthdate", label: "Eldest" },
], skip);

export const familiarFilters = (options, skip = "") => build([
    { key: "colorist", label: "Colorist", options: toOptions(options.colorists) },
    { key: "species", label: "Species", options: toOptions(options.species) },
], [], skip);
