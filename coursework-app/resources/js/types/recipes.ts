
/** A tag in the recipe form */
export type TagOption = Pick<Tag, 'id' | 'name'>;

/** recipe's current values for the edit form */
export type EditableRecipe = {
    title: string;
    url_slug: string;
    description: string | null;
    method: string;
    prep_minutes: number | null;
    cook_minutes: number | null;
    servings: number;
    image_url: string | null;
    tag_ids: number[];
    ingredients: EditableIngredient[];
};

/** what a user can do with a recipe */
export type RecipePermissions = {
    update: boolean;
    delete: boolean;
    feature: boolean;
    hide: boolean;
};

/** what a user can do with a comment */
export type CommentPermissions = {
    update: boolean;
    delete: boolean;
};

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

/** A recipes ingredient*/
export type RecipeIngredient = {
    id: number;
    name: string;
    pivot: {
        id: number;
        quantity: string | null; // decimal cast a string
        preparation: string | null;
        position: number;
        unit: { id: number; name: string; abbreviation: string } | null;
    };
};

/** A full Recipe as loaded by recipe/show */
export type Recipe = Omit<RecipeSummary, 'comments_count' | 'favourited_by_count'> & {
    description: string | null;
    method: string;
    ingredients: RecipeIngredient[];
};

/** A comment from CommentResource */
export type RecipeComment = {
    id: number;
    parent_id: number | null;
    deleted: boolean;
    comment_text: string | null;
    user: Author | null;
    created_at: string;
    can: CommentPermissions;
    replies: RecipeComment[];
};

/** A user's public profile, only the fields  */
export interface PublicProfile {
    username: string;
    display_name: string;
    avatar_url: string | null;
    location: string | null;
    bio: string | null;
    joined: string;
}

/** A comment on a user's page */
export interface UserComment {
    id: number;
    comment_text: string;
    is_reply: boolean;
    created_at: string;
    recipe: {
        title: string;
        url_slug: string;
    };
}

/** A meal idea from the TheMealDB */
export type InspirationMeal = {
    id: string;
    name: string;
    category: string | null;
    area: string | null;
    instructions: string;
    image_url: string | null;
    source_url: string | null; // empty if TheMealDB has no source
    ingredients: { name: string; measure: string }[];
};

/** An ingredient in the recipe's dropdown */
export type IngredientOption = {
    id: number;
    name: string;
    default_unit_id: number;
};

/** a unit in the recipe's dropdown */
export type UnitOption = {
    id: number;
    name: string;
    abbreviation: string;
};

/** a recipe's ingredients for the edit form */
export type EditableIngredient = {
    name: string;
    quantity: number | null; // null with a null unit means "to taste"
    unit_id: number | null;
    preparation: string | null;
};
