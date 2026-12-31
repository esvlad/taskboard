export type User = {
    id: number;
    login: string;
    last_name: string;
    first_name: string;
    patronymic: string;
    contact: string;
    role: string;
    status: string;
    full_name: string;
    last_seen_at: string | null;
};

export type Auth = {
    user: User | null;
};

export type Translations = Record<string, Record<string, string>>;

export type SidebarProject = {
    id: number;
    name: string;
    url?: string;
};
