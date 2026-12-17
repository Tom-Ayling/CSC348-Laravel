/** a single entry in a paginator's links array */
export type PaginationLink = {
    url: string | null; // null for disabled links
    label: string;
    active: boolean;
};

//*a paginated collection of resources returned by Laravel */
export type Paginated<T> = {
    data: T[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    total: number;
    from: number | null; // null when there are no results
    to: number | null;
};

/** A recipe or comment author, only the columns eager load selects */
export type Author = {
    username: string;
    profile?: { display_name: string | null } | null;
};

export type Tag = {
    id: number;
    name: string;
    url_slug: string;
};

/** A recipe as loaded by the forCard() scope*/
export type RecipeSummary = {
    id: number;
    title: string;
    url_slug: string;
    featured_at: string | null; // datetimes as strings
    created_at: string;
    prep_minutes: number | null;
    cook_minutes: number | null;
    servings: number;
    image_url: string | null; // the appended accessor, image_path is also sent but not used
    user: Author;
    tags: Tag[];
    comments_count: number;
    favourited_by_count: number;
};
