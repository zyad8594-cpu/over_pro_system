function attrs(ele = new HTMLElement()){
    const self = ele;
    return {
        has: function(qualifiedName){
            return self.hasAttribute(qualifiedName)
        },
        get: function(qualifiedName){
            return self.getAttribute(qualifiedName)
        },
        set: function(qualifiedName, value){
            self.setAttribute(qualifiedName, value);
            return this;
        },
        add: function(...attrs){
            attrs.forEach((at) => {
                for (const key in at) {
                    if (!Object.hasOwn(at, key)) continue;
                    const value = at[key];
                    self.setAttribute(key, value);
                }
            });
            return this;
        },

        remove: function(qualifiedName){
            if(this.has(qualifiedName)) self.removeAttribute(qualifiedName);
            return this;
        },

        toggle: function(qualifiedName, value = ""){
            if(this.has(qualifiedName))
                return this.remove(qualifiedName);
            return this.set(qualifiedName, value);
        },
        toggleVal: function(qualifiedName, value, toggleValue){
            if(!this.has(qualifiedName) || this.get(qualifiedName) == toggleValue)
                return this.set(qualifiedName, value);
            return this.set(qualifiedName, value);
        },
    };
};

function classes(ele = new HTMLElement()){
    const self = ele;
    return {
        has: function(token){
            return self.classList.contains(token)
        },
        get: function(index){
            return self.classList.item(index)
        },
        add: function(...tokens){
            self.classList.add(...tokens);
            return this;
        },
        remove: function(...tokens){
            tokens.forEach(cls => {
                if(self.classList.contains(cls))
                    self.classList.remove(cls);
            });
            return this;
        },

        toggle: function(token){
            if(this.has(token))
                return this.remove(token);
            return this.add(token);
        },
        toggleVal: function(token, toggleValue){
            if(this.has(token))
                return this.remove(token).add(toggleValue);
            if(this.has(toggleValue))
                return this.remove(toggleValue).add(token);
            return this.add(token);
        },
    };
};

function basecOverPro(properties = {}){
    const ret = function(proper = {
        get parent(){ return this; },
        get selector(){ return '' },
        get get(){ return document.querySelector(this.selector); },
        get attr(){ return attrs(this.get) },
        get classes(){ return classes(this.get) },
        contains(other = Node()){ return this.get.contains(other) },
        childe(select = ''){ return  basecOverPro({parent: this, selector: select}) }
    }){
        proper = proper || {};
        return {
            get parent(){ return proper.parent || null; },
            get selector(){ return proper.selector || '' },
            get get(){ return proper.get || document.querySelector(this.selector); },
            get attrs(){ return proper.attr || attrs(this.get) },
            get classes(){ return proper.classes || classes(this.get) },
            contains(other){ return (proper.contains || this.get.contains)(other) },
            childe(select){ return  (proper.childe || basecOverPro)(proper.childe? select : {parent: this, selector: select}) }
        };
    };

    return properties? ret(properties) : ret();
}

function OverProAPP(){
    return {
        ...basecOverPro({selector: "body div.container-fluid div.row"}),
        screen: {
            width: window.innerWidth,
            height: window.innerHeight,
            size: {
                width: window.innerWidth,
                height: window.innerHeight,
            },
        },

         main: {
            ...basecOverPro({parent: this, selector: `${this.parent.selector} main#main`}),
            topBar: basecOverPro({parent: this, selector: `${this.parent.selector} nav#topbar`}),
        },

        sideBar: basecOverPro({parent: this, selector: `${this.parent.selector} nav#sidebar.sidebar`}),
    };
};

