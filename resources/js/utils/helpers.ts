export type Attrs = {
    has: (attrname: string)=>boolean,
    get: (key: string)=> string|null,
    set: (attrname: string, value: string)=>Attrs,
    add: (attr: [string, string], ...attrs: [string, string][])=>Attrs,
    remove: (attrname: string, ...attrsnames: string[])=>Attrs,
    toggle: (attrname: string, attrvalue: string)=>Attrs,
    toggleVal: (attrname: string, attrvalue: string, attrtogglevalue: string)=>Attrs
};

export type Classes = {
    has: (cls: string)=>boolean,
    get: (index: number)=> string|null,
    set: (cls: string)=>Classes,
    add: (cls: string, ...clses: string[])=>Classes,
    remove: (cls: string, ...clses: string[])=>Classes,
    toggle: (cls: string)=>Classes,
    toggleVal: (cls: string, tooglecls: string)=>Classes
};

export type App = HTMLElement | Document | Window;
type EvFunc<This, Ev, R> = (this: This, ev: Ev)=>R;
type Key = (HTMLElementEventMap | DocumentEventMap | WindowEventMap);

export type OpBasecs<P = any> = {
    selector?: string,
    parent?: P,
    get?: App | null,
    attr?: Attrs,
    classes?: Classes,
    contains?(other: any): boolean,
    childe?(selector: string): Basecs<Basecs<P>>,
    addEventListener?<T, K extends keyof Key, R = any>(
        type: K | string,
        listener: EvFunc<T, Key[K], any> | EventListenerOrEventListenerObject,
        options?: boolean | AddEventListenerOptions): R,
};

export type Basecs<P = any> = {
    selector: string,
    parent?: P,
    get: App | null,
    attr: Attrs,
    classes: Classes,
    contains(other: any): boolean,
    childe(selector: string): Basecs<Basecs<P>>,
    addEventListener(
        type: string,
        listener: (ev: any)=>any,
        options?: boolean | AddEventListenerOptions): any,
};

export function attrs(self: HTMLElement | null): Attrs{
    return {
        has(attrname: string){
            return (self)? self.hasAttribute(attrname) : false
        },
        get(attrname: string){
            return (self)? self.getAttribute(attrname) : ''
        },
        set(attrname: string, attrvalue: string){
            self?.setAttribute(attrname, attrvalue);
            return this;
        },
        add(attr: [string, string], ...attrs: [string, string][]){
            if(self)[attr, ...attrs].forEach(at => self.setAttribute(...at));
            return this;
        },

        remove(attrname: string, ...attrsnames: string[]){
            if(self)[attrname, ...attrsnames].forEach(at=>{if(this.has(at)) self.removeAttribute(at)});
            return this;
        },

        toggle(attrname: string, attrvalue: string){
            if(this.has(attrname))
                return this.remove(attrname);
            return this.set(attrname, attrvalue);
        },
        toggleVal(attrname: string, attrvalue: string, attrtogglevalue: string){
            if(!this.has(attrname) || this.get(attrname) == attrtogglevalue)
                return this.set(attrname, attrvalue);
            return this.set(attrname, attrvalue);
        },
    };
};

export function classes(self: HTMLElement | null): Classes{
    return {
        has(cls: string){
            return (self)? self.classList.contains(cls) : false
        },
        get(index: number){
            return (self)? self.classList.item(index) : ''
        },
        set(cls: string){
            self?.classList.add(cls);
            return this;
        },
        add(cls: string, ...clses: string[]){
            self?.classList.add(cls, ...clses);
            return this;
        },
        remove(cls: string, ...clses: string[]){
            if(self)[cls, ...clses].forEach(cl => {
                if(self.classList.contains(cl))
                    self.classList.remove(cl);
            });
            return this;
        },

        toggle(cls: string){
            if(this.has(cls)) self?.classList.toggle(cls);
            return this;
        },
        toggleVal(cls: string, tooglecls: string){
            if(self?.classList.contains(cls))
            {
                self.classList.remove(cls);
                self.classList.add(tooglecls);
            }

            else if(self?.classList.contains(tooglecls))
            {
                self.classList.remove(tooglecls);
                self.classList.add(cls);
            }
            else self?.classList.add(cls);
            return this;
        },
    };
};




export function basecs<P = any>(properties?: OpBasecs<P>): Basecs<P>{
        properties = properties || {};
        properties.selector = properties.selector || '';
        properties.get = properties.get || (document.querySelector(properties.selector) as HTMLElement | null);
        properties.attr = properties.attr || attrs(properties.get as HTMLElement | null);
        properties.classes = properties.classes || classes(properties.get as HTMLElement | null);
        return {
            selector: properties.selector,
            parent: properties.parent,
            get: properties.get,
            attr: properties.attr,
            classes: properties.classes,
            contains(other: any): boolean{
                return properties.contains? properties.contains(other) : (properties.get? (properties.get as HTMLElement | Document).contains(other) : false)
            },
            childe(selector: string){
                return properties.childe?
                    properties.childe(selector) :
                    basecs({
                        selector: selector,
                        parent: this,
                        get: (this.get  as HTMLElement | Document | null)?.querySelector(selector) as App
                    })
            },

            addEventListener(
                type: string,
                listener: (ev: any)=>any,
                options?: boolean | AddEventListenerOptions
            ){
                    return (properties?.addEventListener?
                        properties.addEventListener(type, listener as EventListenerOrEventListenerObject, options) :
                        properties?.get?.addEventListener(type, listener, options));
            },
        };
}

export function OverProAPP(){
    return {
        ...basecs({
            selector: "window",
            parent: null,
            get: window,
        }),
        doc(){return {
            ...basecs({
                selector: "doc",
                parent: this,
                get: window.document,
            }),

            html(){return {
                ...basecs({
                    selector: "html",
                    parent: this,
                    get: window.document.documentElement,
                }),

                head(){return {
                    ...basecs({
                        parent: this,
                        selector: "head",
                        get: window.document.head,
                    }),
                }},

                body(){return {
                    ...basecs({
                        parent: this,
                        selector: "body",
                        get: window.document.body,
                    }),

                    header(){return {
                        ...basecs({
                            parent: this,
                            selector: `${this.selector} header#topbar`,
                        }),

                        themeSwitcher(){return {
                            ...basecs({
                                parent: this,
                                selector: `${this.selector} #themeSwitcher`,
                            }),
                        }},
                    }},

                    main(){return {
                        ...basecs({
                            parent: this,
                            selector: `${this.selector} main#main`,
                        }),

                    }},

                    sideBar(){return {
                        ...basecs({
                            parent: this,
                            selector: `${this.selector} nav#sidebar`,
                        }),
                    }},
                }},

            }},

        }},

        width: window.innerWidth,
        height: window.innerHeight,
        size: {
            width: window.innerWidth,
            height: window.innerHeight,
        },

    };
};
